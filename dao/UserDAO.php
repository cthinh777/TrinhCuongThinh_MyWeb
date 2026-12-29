
<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Lấy tất cả người dùng
    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user = new User(
                $row["fullname"],
                $row["username"],
                $row["email"],
                $row["password_hash"]
            );

            $user->id = (int)$row["id"];
            $user->phone = $row["phone"];
            $user->address = $row["address"];
            $user->avatar = $row["avatar"];
            $user->role = $row["role"];
            $user->status = (int)$row["status"];
            $user->created_at = $row["created_at"];
            $user->updated_at = $row["updated_at"];

            $users[] = $user;
        }

        return $users;
    }

    // Lấy người dùng theo ID
    public function getById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new User(
            $row["fullname"],
            $row["username"],
            $row["email"],
            $row["password_hash"]
        );

        $user->id = (int)$row["id"];
        $user->phone = $row["phone"];
        $user->address = $row["address"];
        $user->avatar = $row["avatar"];
        $user->role = $row["role"];
        $user->status = (int)$row["status"];
        $user->created_at = $row["created_at"];
        $user->updated_at = $row["updated_at"];

        return $user;
    }

    // Thêm người dùng
    public function insert(User $user): bool
    {
        $sql = "INSERT INTO users
                (fullname, username, email, password_hash,
                 phone, address, avatar, role, status)
                VALUES
                (:fullname, :username, :email, :password_hash,
                 :phone, :address, :avatar, :role, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash(
                $user->password_hash,
                PASSWORD_DEFAULT
            ),
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status
        ]);
    }

    // Cập nhật người dùng
    public function update(User $user): bool
    {
        $sql = "UPDATE users SET
                fullname = :fullname,
                username = :username,
                email = :email,
                phone = :phone,
                address = :address,
                avatar = :avatar,
                role = :role,
                status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status,
            "id" => $user->id
        ]);
    }

    // Đổi mật khẩu
    public function updatePassword(int $id, string $password): bool
    {
        $sql = "UPDATE users
                SET password_hash = :password_hash
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "password_hash" => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            "id" => $id
        ]);
    }

    // Xóa người dùng
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->rowCount() > 0;
    }
}
