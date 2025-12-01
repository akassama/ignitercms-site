<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Users extends Migration
{
    public function up()
    {
        // Load the CustomConfig
        $customConfig = config('CustomConfig');

        $this->forge->addField([
            'user_id' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
                'unique' => true,
            ],
            'first_name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'last_name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'status' => [
                'type' => 'INT',
                'default' => 0,
                'null' => true,
            ],
            'role' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => getDefaultProfileImagePath(),
            ],
            'profile_picture' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => '',
                'null' => true,
            ],
            'twitter_link' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => null,
                'null' => true,
            ],
            'facebook_link' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => null,
                'null' => true,
            ],
            'instagram_link' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => null,
                'null' => true,
            ],
            'linkedin_link' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => null,
                'null' => true,
            ],
            'about_summary' => [
                'type' => 'VARCHAR',
                'constraint' => '500',
                'default' => null,
                'null' => true,
            ],
            'upload_directory' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => generateUserDirectory('user'),
            ],
            'password_change_required' => [
                'type' => 'BOOLEAN',
                'default' => false,
                'null' => true,
            ],
            'remember_token' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'default' => null,
                'null' => true,
            ],
            'expires_at' => [
                'type' => 'TIMESTAMP',
                'null' => true
            ],
            'last_login' => [
                'type' => 'TIMESTAMP',
                'null' => true
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp',
        ]);

        $this->forge->addKey('user_id', true);

        // Custom Optimization - Indexing
        $this->forge->addKey('first_name');
        $this->forge->addKey('last_name');
        $this->forge->addKey('username');
        $this->forge->addKey('email');
        $this->forge->addKey('profile_picture');
        $this->forge->addKey('created_at');

        $this->forge->createTable('users');

        //Insert default record
        $data = [
            [
                'user_id' => getGUID(getDefaultAdminGUID()),
                'first_name'    => 'Abdoulie',
                'last_name'    => 'Kassama',
                'username'    => 'akassama',
                'email'    => 'admin@ignitercms.com',
                'password' => password_hash('TIXNaK7MPKASQa%S', PASSWORD_DEFAULT),
                'status'    => 1,
                'role'    => $customConfig->userRoles['Admin'],
                'profile_picture'    => getDefaultProfileImagePath(),
                'twitter_link'    => 'https://x.com/abdouliekassama',
                'facebook_link'    => 'https://www.facebook.com/abdoulie.s.kassama',
                'instagram_link'    => 'https://www.instagram.com/lai_kassama/',
                'linkedin_link'    => 'https://linkedin.com/in/akassama',
                'about_summary'    => 'Hello! I\'m Abdoulie Kassama, the administrator of this platform and developer of IgniterCMS. You can connect with me on social media through the links provided. I\'m here to help and support our community!',
                'upload_directory' => "admin_akassama",
                'password_change_required' => false
            ],
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
    
}