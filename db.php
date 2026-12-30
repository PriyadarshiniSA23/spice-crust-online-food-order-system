
<?php
$host = "sql212.infinityfree.com";
$username = "if0_43754274";
$password = "ZuQ4ZFZGMg";
$database = "if0_43754274_foodorder_database";

// Create MySQL connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

function acquireAdvisoryLock(mysqli $connection, string $lockName): void
{
    $lockStmt = $connection->prepare("SELECT GET_LOCK(?, 10) AS lock_acquired");
    if (!$lockStmt) {
        throw new RuntimeException("Could not prepare the database lock.");
    }

    $lockStmt->bind_param("s", $lockName);
    if (!$lockStmt->execute()) {
        $lockStmt->close();
        throw new RuntimeException("Could not acquire the database lock.");
    }

    $row = $lockStmt->get_result()->fetch_assoc();
    $lockStmt->close();
    if ((int)($row["lock_acquired"] ?? 0) !== 1) {
        throw new RuntimeException("Timed out waiting for the database lock.");
    }
}

function releaseAdvisoryLock(mysqli $connection, string $lockName): void
{
    $lockStmt = $connection->prepare("SELECT RELEASE_LOCK(?) AS lock_released");
    if (!$lockStmt) {
        throw new RuntimeException("Could not prepare the database lock release.");
    }

    $lockStmt->bind_param("s", $lockName);
    if (!$lockStmt->execute()) {
        $lockStmt->close();
        throw new RuntimeException("Could not release the database lock.");
    }

    $row = $lockStmt->get_result()->fetch_assoc();
    $lockStmt->close();
    if ((int)($row["lock_released"] ?? 0) !== 1) {
        throw new RuntimeException("The database lock was not released.");
    }
}

function generateCustomerIdentifier(mysqli $connection): string
{
    $result = $connection->query(
        "SELECT COALESCE(
            MAX(CAST(SUBSTRING(`customer_id`, 5) AS UNSIGNED)),
            0
         ) AS highest_id
         FROM `customers`
         WHERE BINARY `customer_id` REGEXP '^CUS-[0-9]+$'"
    );

    if (!$result) {
        throw new RuntimeException("Could not read the highest customer ID.");
    }

    $row = $result->fetch_assoc();
    $result->free();
    $highestId = max(10000, (int)($row["highest_id"] ?? 0));
    $nextId = $highestId + 1;

    return "CUS-" . str_pad((string)$nextId, 5, "0", STR_PAD_LEFT);
}

function generateOrderIdentifier(mysqli $connection): string
{
    $selectStmt = $connection->prepare(
        "SELECT last_number FROM identifier_counters WHERE prefix = 'ORD' FOR UPDATE"
    );
    if (!$selectStmt) {
        throw new RuntimeException("Could not prepare order identifier allocation.");
    }
    $selectStmt->execute();
    $row = $selectStmt->get_result()->fetch_assoc();
    $selectStmt->close();

    $nextId = $row ? ((int)$row["last_number"] + 1) : 1;
    $updateStmt = $connection->prepare(
        "UPDATE identifier_counters SET last_number = ? WHERE prefix = 'ORD'"
    );
    if (!$updateStmt) {
        throw new RuntimeException("Could not prepare order identifier update.");
    }
    $updateStmt->bind_param("i", $nextId);
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        throw new RuntimeException("Could not update the order identifier counter.");
    }
    $updateStmt->close();

    return "ORD-" . str_pad((string)$nextId, 6, "0", STR_PAD_LEFT);
}

function generateMenuIdentifier(mysqli $connection): string
{
    $selectStmt = $connection->prepare(
        "SELECT last_number FROM identifier_counters WHERE prefix = 'ITEM' FOR UPDATE"
    );
    if (!$selectStmt) {
        throw new RuntimeException("Could not prepare menu identifier allocation.");
    }
    $selectStmt->execute();
    $row = $selectStmt->get_result()->fetch_assoc();
    $selectStmt->close();

    $nextId = $row ? ((int)$row["last_number"] + 1) : 1;
    $updateStmt = $connection->prepare(
        "UPDATE identifier_counters SET last_number = ? WHERE prefix = 'ITEM'"
    );
    if (!$updateStmt) {
        throw new RuntimeException("Could not prepare menu identifier update.");
    }
    $updateStmt->bind_param("i", $nextId);
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        throw new RuntimeException("Could not update the menu identifier counter.");
    }
    $updateStmt->close();

    return "ITEM-" . str_pad((string)$nextId, 3, "0", STR_PAD_LEFT);
}

function resequenceDisplayNumbers(mysqli $connection, string $entity): void
{
    $definitions = [
        "customers" => [
            "table" => "customers",
            "id" => "customer_id",
            "number" => "customer_number"
        ]
    ];

    if (!isset($definitions[$entity])) {
        throw new InvalidArgumentException("Unknown display-number entity.");
    }

    $definition = $definitions[$entity];
    $lockName = "spice_crust_" . $entity . "_display_number_resequence";
    acquireAdvisoryLock($connection, $lockName);

    try {
        $selectSql = sprintf(
            "SELECT `%s` FROM `%s` ORDER BY `created_at` ASC, `%s` ASC",
            $definition["id"],
            $definition["table"],
            $definition["id"]
        );
        $rows = $connection->query($selectSql);
        if (!$rows) {
            throw new RuntimeException("Could not read records for display numbering.");
        }

        $updateSql = sprintf(
            "UPDATE `%s` SET `%s` = ? WHERE `%s` = ?",
            $definition["table"],
            $definition["number"],
            $definition["id"]
        );
        $updateStmt = $connection->prepare($updateSql);

        if (!$updateStmt) {
            $rows->free();
            throw new RuntimeException("Could not prepare display-number update.");
        }

        $number = 0;
        while ($row = $rows->fetch_assoc()) {
            $number++;
            $permanentId = (string)$row[$definition["id"]];
            $updateStmt->bind_param("is", $number, $permanentId);

            if (!$updateStmt->execute()) {
                $updateStmt->close();
                $rows->free();
                throw new RuntimeException("Could not update a display number.");
            }
        }

        $updateStmt->close();
        $rows->free();
    } finally {
        releaseAdvisoryLock($connection, $lockName);
    }
}
?>
