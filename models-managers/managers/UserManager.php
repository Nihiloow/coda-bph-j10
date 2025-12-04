<?php

class UserManager extends AbstractManager
{
    public function __construct()
    {
        parent::__construct();
    }

    public function create(User $user): User
    {
        $query = $this->db->prepare("INSERT INTO users (firstName, lastName, email, password, created_at) VALUES (:firstname, :lastname, :email, :password, :created_at);");
        $parameters = [
            "firstname" => $user->getFirstName(),
            "lastname" => $user->getLastName(),
            "email" => $user->getEmail(),
            "password" => $user->getPassword(),
            "created_at" => $user->getCreatedAt()->format("Y-m-d H:i:s"),
        ];
        
        $query-> execute($parameters);
        return $user;
    }

    public function update(User $user): User
    {
        $query = $this->db->prepare("UPDATE users SET firstName = :firstname, lastName = :lastname, email = :email, password = :password, created_at = :created_at WHERE id = :id");
        $parameters = [
            "firstname"=> $user->getFirstName(),
            "lastname"=> $user->getLastName(),
            "email"=> $user->getEmail(),
            "password"=> $user->getPassword(),
            "created_at"=> $user->getCreatedAt()->format("Y-m-d H:i:s"),
            "id"=> $user->getId()
        ];
        $query->execute($parameters);
        return $user;
    }

    public function delete(User $user): void
    {
        $query = $this->db->prepare("DELETE FROM users WHERE id = :id");
        $parameters = [
            "id"=> $user->getId(),
        ];
        $query->execute($parameters);
    }

    public function findOne(User $user): ?User
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $parameters = [
            "id"=> $user->getId(),
        ];
        $query->execute($parameters);
        $result = $query->fetch(\PDO::FETCH_ASSOC);

        if (isset($result))
        {
            return new User($result["firstName"], $result["lastName"], $result["email"], $result["password"], new DateTime($result["created_at"]), $result["id"]);
        }

        else
        {
            return null;
        }
    }

    public function findAll(): array
    {
        $query = $this->db->prepare("SELECT * FROM users");
        $query->execute();
        $result = $query->fetchAll(\PDO::FETCH_ASSOC);
        $tab = [];

        foreach ($result as $user)
        {
            $tab[] = new User($user["firstName"], $user["lastName"], $user["email"], $user["password"], new DateTime($user["created_at"]), $user["id"]);
        }

        return $tab;
    }



    
}