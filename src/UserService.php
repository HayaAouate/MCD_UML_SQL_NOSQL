<?php
require_once 'User.php';

class UserService {
    private PDO $pdo;
    private MongoDB\Driver\Manager $mongo;
    private string $mongoDbName;

    public function __construct(string $dbHost, string $dbName, string $dbUser, string $dbPass, string $mongoUri, string $mongoDbName) {
        $dsn = "pgsql:host=$dbHost;port=5432;dbname=$dbName";
        $this->pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $this->mongo = new MongoDB\Driver\Manager($mongoUri);
        $this->mongoDbName = $mongoDbName;
    }

    public function create(User $user): User {
        $stmt = $this->pdo->prepare("INSERT INTO utilisateur (role_id, email, nom, prenom, mot_de_passe) VALUES (:role_id, :email, :nom, :prenom, :mdp) RETURNING id");
        $stmt->execute([
            'role_id' => $user->getRoleId(),
            'email' => $user->getEmail(),
            'nom' => $user->getNom(),
            'prenom' => 'Test', 
            'mdp' => 'test'
        ]);
        
        $result = $stmt->fetch();
        
        if ($user instanceof Learner) {
            return new Learner($user->getEmail(), $user->getNom(), $result['id']);
        }
        return new Trainer($user->getEmail(), $user->getNom(), $result['id']);
    }

    public function findById(int $id): ?User {
        $stmt = $this->pdo->prepare("SELECT id, role_id, email, nom FROM utilisateur WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        if ($data['role_id'] == 1) {
            return new Learner($data['email'], $data['nom'], $data['id']);
        } else {
            return new Trainer($data['email'], $data['nom'], $data['id']);
        }
    }

    public function logConnection(int $userId): void {
        $bulk = new MongoDB\Driver\BulkWrite();
        
        $log = [
            'user_id' => $userId,
            'action' => 'LOGIN',
            'timestamp' => new MongoDB\BSON\UTCDateTime(),
            'metadata' => [
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla'
            ]
        ];

        $bulk->insert($log);
        $this->mongo->executeBulkWrite($this->mongoDbName . '.connection_logs', $bulk);
    }
}
