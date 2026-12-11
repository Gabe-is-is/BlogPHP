<?php

namespace src\Models;

use \PDO;
use PDOException;
use Throwable;

class Database
{
   private string $host;
   private string $database;
   private string $password;
   private string $user;
   public function getPDO()
   {
      try {
         $instanciandoPDO = new PDO('mysql:host=localhost;port=3306;dbname=blog_php;charset=utf8mb4', 'root');
         $instanciandoPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
         return $instanciandoPDO;
      } catch (PDOException $e) {
         header('Location: /500', true, 302);
         exit;
      }
   }
}
