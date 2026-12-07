<?php

const MOBILE_INDUSTRIES = [
    'barbershop' => 'Barbershops',
    'salon' => 'Salons & spas',
    'auto-service' => 'Auto services',
    'healthcare' => 'Healthcare',
    'restaurant' => 'Restaurants',
    'retail' => 'Retail & services',
    'other' => 'Other',
];

function mobileDirectorySearch(PDO $db, string $query, string $industry, int $page): array {
    if (strlen($query) > 100 || ($industry !== '' && !isset(MOBILE_INDUSTRIES[$industry]))
        || $page < 1 || $page > 1000) {
        throw new InvalidArgumentException('Choose a valid search, industry, and page.');
    }
    $where = 'is_active = 1 AND is_publicly_listed = 1';
    $params = [];
    if ($industry !== '') {
        $where .= ' AND industry = :industry';
        $params[':industry'] = $industry;
    }
    if ($query !== '') {
        $where .= " AND (name LIKE :name_query ESCAPE '!' OR slug LIKE :slug_query ESCAPE '!')";
        $escaped = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $query) . '%';
        $params[':name_query'] = $escaped;
        $params[':slug_query'] = $escaped;
    }
    $count = $db->prepare("SELECT COUNT(*) FROM businesses WHERE $where");
    $count->execute($params);
    $total = (int)$count->fetchColumn();
    $stmt = $db->prepare("SELECT id, name, slug, industry FROM businesses WHERE $where ORDER BY name, id LIMIT :limit OFFSET :offset");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', 25, PDO::PARAM_INT);
    $stmt->bindValue(':offset', ($page - 1) * 25, PDO::PARAM_INT);
    $stmt->execute();
    return ['tenants' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'page' => $page,
        'total_pages' => max(1, (int)ceil($total / 25)), 'total' => $total];
}
