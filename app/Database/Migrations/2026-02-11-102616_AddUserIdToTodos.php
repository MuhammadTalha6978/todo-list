<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTodos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('todos', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true, // Nullable for existing guest tasks if any
                'after'      => 'id'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('todos', 'user_id');
    }
}
