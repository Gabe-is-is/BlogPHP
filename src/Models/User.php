<?php

namespace src\Models;

use PDOException;
use src\Domain\Dtos\User\UserCreateDto;
use src\Domain\Dtos\User\UserLoginDto;

use \PDO;

class User extends Database
{
     public function create(UserCreateDto $create)
     {
          try {
               $pdo = $this->getPDO();
               $sql = 'INSERT INTO users (name, email, password, terms) VALUES (:name, :email, :password, :terms)';
               $stmt = $pdo->prepare($sql);
               $stmt->execute([
                    ':name' => $create->getName(),
                    ':email' => $create->getEmail(),
                    ':password' => password_hash($create->getPassword(), PASSWORD_DEFAULT),
                    ':terms' => $create->getTerms()
               ]);
               header('Location: /login', true, 302);
               exit;
          } catch (PDOException $e) {
               http_response_code(500);
               exit;
          }
     }

     public function login(UserLoginDto $login)
     {
          try {
               $pdo = $this->getPDO();
               $sql = 'SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1';
               $stmt = $pdo->prepare($sql);
               $stmt->execute([
                    ':email' => $login->getEmail()
               ]);

               $user = $stmt->fetch(PDO::FETCH_ASSOC);

               if (!$user || !password_verify($login->getPassword(), $user['password'])) {
                    http_response_code(401);
                    die('E-mail ou senha incorretos.');
               }

               if (session_status() === PHP_SESSION_NONE) {
                    session_start();
               }

               session_regenerate_id(true);

               $_SESSION['user_id'] = $user['id'];
               $_SESSION['user_name'] = $user['name'];
               $_SESSION['user_email'] = $user['email'];

               header('Location: /dashboard', true, 302);
               exit;
          } catch (PDOException $e) {
               http_response_code(500);
               die('Erro interno no servidor.');
          }
     }
}
