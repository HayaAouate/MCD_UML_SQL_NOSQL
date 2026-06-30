<?php
require_once 'UserService.php';

$config = parse_ini_file('.env.dist');

try {
    $userService = new UserService(
        $config['DB_HOST'],
        $config['DB_NAME'],
        $config['DB_USER'],
        $config['DB_PASS'],
        $config['MONGO_URI'],
        $config['MONGO_DB']
    );

    echo "Start\n";

    $newUser = new Learner('test@test.com', 'Test');
    $createdUser = $userService->create($newUser);
    echo "Create OK: " . $createdUser->getId() . "\n";

    $fetchedUser = $userService->findById($createdUser->getId());
    echo "Fetch OK: " . $fetchedUser->getRoleName() . "\n";

    $userService->logConnection($fetchedUser->getId());
    echo "Log OK\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
