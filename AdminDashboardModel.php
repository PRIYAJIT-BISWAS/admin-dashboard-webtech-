<?php

class AdminDashboardModel
{
    private $pdo;

    // Keep using the PDO connection provided by the caller.
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Count users and courses for the dashboard summary.
    public function getDashboardCounts()
    {
        $userStatement = $this->pdo->prepare('SELECT COUNT(*) FROM users');
        $userStatement->execute();
        $userCount = $userStatement->fetchColumn();

        $courseStatement = $this->pdo->prepare('SELECT COUNT(*) FROM courses');
        $courseStatement->execute();
        $courseCount = $courseStatement->fetchColumn();

        return [
            'total_users' => (int) $userCount,
            'total_courses' => (int) $courseCount,
        ];
    }

    // Return user details without selecting password data.
    public function getUsers()
    {
        $statement = $this->pdo->prepare(
            'SELECT user_id, name, email, role
             FROM users
             ORDER BY user_id ASC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // Include instructor names while keeping courses without instructors.
    public function getCourses()
    {
        $statement = $this->pdo->prepare(
            'SELECT courses.course_id, courses.course_name, courses.status,
                    users.name AS instructor_name
             FROM courses
             LEFT JOIN users ON courses.instructor_id = users.user_id
             ORDER BY courses.course_id ASC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCourseStatuses()
    {
        $statement = $this->pdo->prepare(
            "SELECT DISTINCT status
             FROM courses
             WHERE status <> ''
             ORDER BY status ASC"
        );
        $statement->execute();
        $statuses = $statement->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array('Available', $statuses, true)) {
            $statuses[] = 'Available';
        }

        return $statuses;
    }

    public function insertCourse($courseName, $status)
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO courses (course_name, instructor_id, status)
             VALUES (:course_name, NULL, :status)'
        );

        return $statement->execute([
            'course_name' => $courseName,
            'status' => $status,
        ]);
    }

    // Fetch the main system settings record.
    public function getSystemSettings()
    {
        $statement = $this->pdo->prepare(
            'SELECT setting_id, system_name, admin_email
             FROM system_settings
             WHERE setting_id = :setting_id'
        );
        $statement->execute(['setting_id' => 1]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateSystemSettings($systemName, $adminEmail)
    {
        $statement = $this->pdo->prepare(
            'UPDATE system_settings
             SET system_name = :system_name, admin_email = :admin_email
             WHERE setting_id = :setting_id'
        );

        $statement->execute([
            'system_name' => $systemName,
            'admin_email' => $adminEmail,
            'setting_id' => 1,
        ]);

        $settings = $this->getSystemSettings();

        return $settings !== false
            && $settings['system_name'] === $systemName
            && $settings['admin_email'] === $adminEmail;
    }
}
