<?php
function db_connect(): PDO {
    static $conn = null;
    if ($conn instanceof PDO) return $conn;

    $dsn = 'mysql:host=127.0.0.1;dbname=portfolio;charset=utf8mb4';
    $conn = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $conn;
}

function db_table_for_file(string $file): ?string {
    return match ($file) {
        'about' => 'about',
        'projects' => 'projects',
        'experiences' => 'experiences',
        'skills' => 'skills',
        'leads' => 'leads',
        'users' => 'users',
        'tokens' => 'tokens',
        default => null,
    };
}

function db_read(string $file): array {
    $table = db_table_for_file($file);
    if (!$table) return [];

    $conn = db_connect();
    $stmt = $conn->query("SELECT * FROM `$table` ORDER BY id ASC");
    $rows = $stmt->fetchAll();
    return array_map(fn($row) => db_row_to_json_shape($table, $row), $rows);
}

function db_write(string $file, $data): void {
    if ($file !== 'tokens') return;

    $conn = db_connect();
    $conn->exec('DELETE FROM `tokens`');
    if (!is_array($data)) return;

    foreach ($data as $row) {
        if (!is_array($row)) continue;
        $stmt = $conn->prepare('INSERT INTO `tokens` (`token`, `user_id`, `role`, `expires_at`, `created_at`) VALUES (?, ?, ?, ?, ?)');
        $token = $row['token'] ?? '';
        $userId = $row['user_id'] ?? '';
        $role = $row['role'] ?? null;
        $expiresAt = $row['expires_at'] ?? null;
        $createdAt = $row['created_at'] ?? ($row['createdAt'] ?? date('c'));
        $stmt->execute([$token, $userId, $role, $expiresAt, $createdAt]);
    }
}

function db_find_all(string $file, callable $filter = null): array {
    $records = db_read($file);
    if ($filter) $records = array_values(array_filter($records, $filter));
    return array_values($records);
}

function db_find_one(string $file, string $key, $value) {
    $table = db_table_for_file($file);
    if (!$table) return null;

    $conn = db_connect();
    if ($key === '_id') {
        $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `external_id` = ? LIMIT 1");
    } elseif ($key === 'slug') {
        $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `slug` = ? LIMIT 1");
    } else {
        $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$key` = ? LIMIT 1");
    }
    $stmt->execute([$value]);
    $row = $stmt->fetch();
    return $row ? db_row_to_json_shape($table, $row) : null;
}

function db_allowed_columns(string $table): array {
    return match ($table) {
        'about' => ['external_id','name','headline','bio','location','email','linkedin','availability','resume_url','stats_json','created_at','updated_at'],
        'projects' => ['external_id','title','slug','category','type','short_description','description','thumbnail','tech_stack_json','live_url','source_code','featured','status','project_order','created_at','updated_at'],
        'experiences' => ['external_id','company','role','type','location','start_date','end_date','current_flag','description','tags_json','scene','experience_order','created_at','updated_at'],
        'skills' => ['external_id','category','color','skill_order','items_json','created_at','updated_at'],
        'leads' => ['external_id','name','email','service','message','status','ip','created_at','updated_at'],
        'users' => ['external_id','username','email','password','role','last_login','created_at','updated_at'],
        'tokens' => ['token','user_id','role','expires_at','created_at'],
        default => [],
    };
}

function db_insert(string $file, array $data): array {
    $table = db_table_for_file($file);
    if (!$table) return [];

    $conn = db_connect();
    $externalId = $data['_id'] ?? new_id();
    $createdAt = date('c');
    $updatedAt = date('c');

    $payload = array_merge($data, [
        '_id' => $externalId,
        'createdAt' => $createdAt,
        'updatedAt' => $updatedAt,
    ]);

    $insert = db_row_from_json_shape($table, $payload);
    $allowedColumns = db_allowed_columns($table);

    $filtered = [];
    foreach ($insert as $key => $value) {
        if (in_array($key, $allowedColumns, true)) {
            $filtered[$key] = $value;
        }
    }

    $columns = array_keys($filtered);
    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
    $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array_values($filtered));
    return db_row_to_json_shape($table, $filtered);
}

function db_update(string $file, string $id, array $data): ?array {
    $table = db_table_for_file($file);
    if (!$table) return null;

    $conn = db_connect();
    $existing = db_find_one($file, '_id', $id);
    if (!$existing) return null;

    $row = array_merge($existing, $data, ['_id' => $id, 'updatedAt' => date('c')]);
    $insert = db_row_from_json_shape($table, $row);
    $sets = [];
    $values = [];
    $allowedColumns = db_allowed_columns($table);
    foreach ($insert as $k => $v) {
        if ($k === 'id' || !in_array($k, $allowedColumns, true)) continue;
        $sets[] = "`$k` = ?";
        $values[] = $v;
    }
    if (!$sets) return null;
    $values[] = $id;
    $stmt = $conn->prepare("UPDATE `$table` SET " . implode(', ', $sets) . " WHERE `external_id` = ?");
    $stmt->execute($values);
    return db_find_one($file, '_id', $id);
}

function db_upsert_one(string $file, array $data): array {
    $existing = db_read($file);
    if (empty($existing)) {
        return db_insert($file, $data);
    }
    return db_update($file, $existing[0]['_id'] ?? '', $data) ?? db_insert($file, $data);
}

function db_delete(string $file, string $id): bool {
    $table = db_table_for_file($file);
    if (!$table) return false;

    $conn = db_connect();
    $stmt = $conn->prepare("DELETE FROM `$table` WHERE `external_id` = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

function new_id(): string {
    return uniqid('', true);
}

function db_row_to_json_shape(string $table, array $row): array {
    $out = [];
    foreach ($row as $k => $v) {
        $out[$k] = $v;
    }
    $out['_id'] = $out['external_id'] ?? ($out['_id'] ?? '');
    $out['createdAt'] = $out['created_at'] ?? ($out['createdAt'] ?? null);
    $out['updatedAt'] = $out['updated_at'] ?? ($out['updatedAt'] ?? null);
    $out['order'] = $out['project_order'] ?? ($out['experience_order'] ?? ($out['skill_order'] ?? $out['order'] ?? null));
    $out['status'] = $out['status'] ?? null;
    $out['featured'] = $out['featured'] ?? null;
    $out['current'] = $out['current_flag'] ?? null;
    $out['tags'] = json_decode($out['tags_json'] ?? '[]', true) ?: [];
    $out['techStack'] = json_decode($out['tech_stack_json'] ?? '[]', true) ?: [];
    $out['items'] = json_decode($out['items_json'] ?? '[]', true) ?: [];
    $out['stats'] = json_decode($out['stats_json'] ?? '[]', true) ?: [];
    if ($table === 'projects') {
        $out['shortDescription'] = $out['short_description'] ?? null;
        $out['description'] = $out['description'] ?? null;
        $out['thumbnail'] = $out['thumbnail'] ?? null;
        $out['liveUrl'] = $out['live_url'] ?? null;
        $out['sourceCode'] = $out['source_code'] ?? null;
        $out['slug'] = $out['slug'] ?? null;
        $out['category'] = $out['category'] ?? null;
        $out['type'] = $out['type'] ?? null;
        $out['featured'] = (bool) ($out['featured'] ?? false);
        $out['status'] = $out['status'] ?? null;
        $out['order'] = (int) ($out['project_order'] ?? 0);
    }
    if ($table === 'experiences') {
        $out['company'] = $out['company'] ?? null;
        $out['role'] = $out['role'] ?? null;
        $out['type'] = $out['type'] ?? null;
        $out['location'] = $out['location'] ?? null;
        $out['startDate'] = $out['start_date'] ?? null;
        $out['endDate'] = $out['end_date'] ?? null;
        $out['current'] = (bool) ($out['current_flag'] ?? false);
        $out['description'] = $out['description'] ?? null;
        $out['tags'] = json_decode($out['tags_json'] ?? '[]', true) ?: [];
        $out['scene'] = $out['scene'] ?? null;
        $out['order'] = (int) ($out['experience_order'] ?? 0);
    }
    if ($table === 'skills') {
        $out['category'] = $out['category'] ?? null;
        $out['color'] = $out['color'] ?? null;
        $out['order'] = (int) ($out['skill_order'] ?? 0);
        $out['items'] = json_decode($out['items_json'] ?? '[]', true) ?: [];
    }
    if ($table === 'about') {
        $out['resumeUrl'] = $out['resume_url'] ?? null;
        $out['stats'] = json_decode($out['stats_json'] ?? '[]', true) ?: [];
    }
    if ($table === 'users') {
        $out['password'] = $out['password'] ?? null;
        $out['email'] = $out['email'] ?? null;
        $out['username'] = $out['username'] ?? null;
        $out['role'] = $out['role'] ?? null;
        $out['lastLogin'] = $out['last_login'] ?? null;
    }
    if ($table === 'leads') {
        $out['name'] = $out['name'] ?? null;
        $out['email'] = $out['email'] ?? null;
        $out['service'] = $out['service'] ?? null;
        $out['message'] = $out['message'] ?? null;
        $out['status'] = $out['status'] ?? null;
        $out['ip'] = $out['ip'] ?? null;
    }
    return $out;
}

function db_row_from_json_shape(string $table, array $row): array {
    $out = [];
    foreach ($row as $k => $v) {
        $out[$k] = $v;
    }
    if ($table === 'projects') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['title'] = $out['title'] ?? null;
        $out['slug'] = $out['slug'] ?? null;
        $out['category'] = $out['category'] ?? null;
        $out['type'] = $out['type'] ?? null;
        $out['short_description'] = $out['shortDescription'] ?? null;
        $out['description'] = $out['description'] ?? null;
        $out['thumbnail'] = $out['thumbnail'] ?? null;
        $out['tech_stack_json'] = json_encode($out['techStack'] ?? []);
        $out['live_url'] = $out['liveUrl'] ?? null;
        $out['source_code'] = $out['sourceCode'] ?? null;
        $out['featured'] = (int) (($out['featured'] ?? false) ? 1 : 0);
        $out['status'] = $out['status'] ?? 'published';
        $out['project_order'] = $out['order'] ?? 0;
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    if ($table === 'experiences') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['company'] = $out['company'] ?? null;
        $out['role'] = $out['role'] ?? null;
        $out['type'] = $out['type'] ?? null;
        $out['location'] = $out['location'] ?? null;
        $out['start_date'] = $out['startDate'] ?? null;
        $out['end_date'] = $out['endDate'] ?? null;
        $out['current_flag'] = (int) (($out['current'] ?? false) ? 1 : 0);
        $out['description'] = $out['description'] ?? null;
        $out['tags_json'] = json_encode($out['tags'] ?? []);
        $out['scene'] = $out['scene'] ?? null;
        $out['experience_order'] = $out['order'] ?? 0;
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    if ($table === 'skills') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['category'] = $out['category'] ?? null;
        $out['color'] = $out['color'] ?? null;
        $out['skill_order'] = $out['order'] ?? 0;
        $out['items_json'] = json_encode($out['items'] ?? []);
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    if ($table === 'about') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['name'] = $out['name'] ?? null;
        $out['headline'] = $out['headline'] ?? null;
        $out['bio'] = $out['bio'] ?? null;
        $out['location'] = $out['location'] ?? null;
        $out['email'] = $out['email'] ?? null;
        $out['linkedin'] = $out['linkedin'] ?? null;
        $out['availability'] = $out['availability'] ?? null;
        $out['resume_url'] = $out['resumeUrl'] ?? null;
        $out['stats_json'] = json_encode($out['stats'] ?? []);
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    if ($table === 'users') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['username'] = $out['username'] ?? null;
        $out['email'] = $out['email'] ?? null;
        $out['password'] = $out['password'] ?? null;
        $out['role'] = $out['role'] ?? null;
        $out['last_login'] = $out['lastLogin'] ?? null;
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    if ($table === 'leads') {
        $out['external_id'] = $out['_id'] ?? ($out['external_id'] ?? null);
        $out['name'] = $out['name'] ?? null;
        $out['email'] = $out['email'] ?? null;
        $out['service'] = $out['service'] ?? null;
        $out['message'] = $out['message'] ?? null;
        $out['status'] = $out['status'] ?? null;
        $out['ip'] = $out['ip'] ?? null;
        $out['created_at'] = $out['createdAt'] ?? null;
        $out['updated_at'] = $out['updatedAt'] ?? null;
    }
    return $out;
}
