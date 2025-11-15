<?php

namespace App\Models;

use function DI\create;

class User
{
    const STATUS_ONLINE = "online";
    const STATUS_OFFLINE = "offline";
    const STATUS_AWAY = "away";

    private ?int $id;
    private string $email;
    private string $password;
    private ?string $userName;
    private ?string $phoneNumber;
    private ?string $address;
    private ?string $status;


    private function __construct(?int $id, string $email, string $password, ?string $userName = null, ?string $phoneNumber = null, ?string $address = null, ?string $status = self::STATUS_ONLINE)
    {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->userName = $userName;
        $this->phoneNumber = $phoneNumber;
        $this->address = $address;
        $this->status = $status;
    }

    public static function create($id, $email, $password) : User
    {
        if(empty($id)) {
            throw new \InvalidArgumentException("ID cannot be empty");
        }

        if(empty($email)) {
            throw new \InvalidArgumentException("Email cannot be empty");
        }

        if(empty($password)) {
            throw new \InvalidArgumentException("Password cannot be empty");
        }


        return new self($id, $email, $password);
    }

    public function changePassword($newPassword)
    {
        $this->password = $newPassword;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getUserName(): string
    {
        return $this->userName;
    }

    public function setUserName(string $userName): void
    {
        $this->userName = $userName;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(string $phoneNumber): void
    {
        $this->phoneNumber = $phoneNumber;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

}