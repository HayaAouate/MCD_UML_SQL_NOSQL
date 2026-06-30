<?php

// Classe abstraite
abstract class User {
    // Encapsulation avec protected pour que les classes filles y aient accès
    protected ?int $id;
    protected string $email;
    protected string $nom;
    protected int $roleId;

    public function __construct(string $email, string $nom, ?int $id = null) {
        $this->setEmail($email);
        $this->setNom($nom);
        $this->id = $id;
    }

    public function getId(): ?int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function getNom(): string { return $this->nom; }
    public function getRoleId(): int { return $this->roleId; }

    public function setEmail(string $email): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Format d'email invalide.");
        }
        $this->email = $email;
    }

    public function setNom(string $nom): void {
        if (strlen(trim($nom)) < 2) {
            throw new InvalidArgumentException("Le nom doit contenir au moins 2 caractères.");
        }
        $this->nom = trim($nom);
    }

    // Polymorphisme
    abstract public function getRoleName(): string;
}

// Héritage
class Learner extends User {
    public function __construct(string $email, string $nom, ?int $id = null) {
        parent::__construct($email, $nom, $id);
        $this->roleId = 1; // Correspond à l'ID 1 dans la table ROLE
    }

    public function getRoleName(): string {
        return "Apprenant";
    }
}

// Héritage
class Trainer extends User {
    public function __construct(string $email, string $nom, ?int $id = null) {
        parent::__construct($email, $nom, $id);
        $this->roleId = 2;
    }

    public function getRoleName(): string {
        return "Formateur";
    }
}
