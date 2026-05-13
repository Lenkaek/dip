<?php
function getAnnouncements($pdo, $user_id = null, $status = null) {
    $sql = "SELECT a.*, u.full_name as user_full_name 
            FROM announcements a 
            JOIN users u ON a.user_id = u.id";
    
    $params = [];
    
    if ($user_id) {
        $sql .= " WHERE a.user_id = ?";
        $params[] = $user_id;
    }
    
    if ($status) {
        $sql .= $user_id ? " AND a.status = ?" : " WHERE a.status = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY a.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getStats($pdo) {
    $total = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
    $found = $pdo->query("SELECT COUNT(*) FROM announcements WHERE status = 'confirmed'")->fetchColumn();
    
    return [
        'total' => $total,
        'found' => $found
    ];
}
?>