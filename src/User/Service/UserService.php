<?php
namespace App\User\Service;

use App\User\Model\UserHydrator;
use App\User\Model\UserModel;
use PDO;

class UserService 
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getUserByCredentials(string $username, string $password): ?UserModel
    {
        $statement = $this->pdo->prepare(
            'select * from "user" u 
            where u.email = :email
            and u.password = :password;'
        );
        $statement->execute(['email' => $username, 'password' => $password]);

        $user = $statement->fetch();
        return $user
            ? new UserHydrator()->hydrate($user)
            : null;
    }
}