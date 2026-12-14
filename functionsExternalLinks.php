<?php

function getExternalLinksConnection() {
    global $host, $dbName, $dbUname, $dbPass;
    $conn = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $dbUname, $dbPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function ensureExternalLinksTable($conn) {
    $conn->exec("
        CREATE TABLE IF NOT EXISTS external_links (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            subtitle VARCHAR(255) DEFAULT 'You Can Fill Out Form',
            url TEXT NOT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $colStmt = $conn->query("SHOW COLUMNS FROM external_links LIKE 'is_active'");
    if (!$colStmt->fetch()) {
        $conn->exec("ALTER TABLE external_links ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1");
    }

    $countStmt = $conn->query("SELECT COUNT(*) FROM external_links");
    $count = (int)$countStmt->fetchColumn();

    if ($count === 0) {
        $seedStmt = $conn->prepare("INSERT INTO external_links (title, subtitle, url) VALUES (?, ?, ?)");
        $defaults = [
            ['EMD & SD', 'You Can Fill Out Form', 'https://docs.google.com/forms/d/e/1FAIpQLSfoMY2v40TU8PgyrhO-LpmGeE7GWFRmflz_oc7I9KBjIhMxOw/viewform?usp=sf_link'],
            ['INVOICE CHANGE REQUEST', 'You Can Fill Out Form', 'https://docs.google.com/forms/d/e/1FAIpQLSdl-PIp7zh6vuOen2XKfpBzG2xqr-HZQdY5UOYz3SwrNp2Oqw/viewform?usp=sf_link'],
            ['ADVANCE PAYMENT', 'You Can Fill Out Form', 'https://docs.google.com/forms/d/e/1FAIpQLSe0NMiZXG5n4N0-2KKesRzJp51GQxfoipUZ1pKoc3V4epz9KQ/viewform?usp=sf_link']
        ];
        foreach ($defaults as $row) {
            $seedStmt->execute($row);
        }
    }
}

function getExternalLinks($activeOnly = false) {
    try {
        $conn = getExternalLinksConnection();
        ensureExternalLinksTable($conn);
        $sql = "SELECT id, title, subtitle, url, is_active, created_at FROM external_links";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY id ASC";
        $stmt = $conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return false;
    }
}

function toggleExternalLinkStatus($id, $isActive) {
    try {
        $conn = getExternalLinksConnection();
        ensureExternalLinksTable($conn);
        $stmt = $conn->prepare("UPDATE external_links SET is_active = ? WHERE id = ?");
        return $stmt->execute([(int)$isActive, (int)$id]);
    } catch (PDOException $e) {
        return false;
    }
}

function insertExternalLink($title, $subtitle, $url) {
    try {
        $conn = getExternalLinksConnection();
        ensureExternalLinksTable($conn);
        $stmt = $conn->prepare("INSERT INTO external_links (title, subtitle, url) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $subtitle, $url]);
    } catch (PDOException $e) {
        return false;
    }
}

function updateExternalLink($id, $title, $subtitle, $url) {
    try {
        $conn = getExternalLinksConnection();
        ensureExternalLinksTable($conn);
        $stmt = $conn->prepare("UPDATE external_links SET title = ?, subtitle = ?, url = ? WHERE id = ?");
        return $stmt->execute([$title, $subtitle, $url, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteExternalLink($id) {
    try {
        $conn = getExternalLinksConnection();
        ensureExternalLinksTable($conn);
        $stmt = $conn->prepare("DELETE FROM external_links WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}
?>
