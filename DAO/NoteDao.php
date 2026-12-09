<?php

namespace DAO;
use Core\Database;
class NoteDao
{
    protected $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function findByUser($userId)
    {
        return $this->db->query('select * from notes where user_id = :user_id', [
            'user_id' => $userId
        ])->get();
    }

    public function findOrFail($id)
    {
        return $this->db->query('select * from notes where id = :id', [
            'id' => $id
        ])->findOrFail();
    }

    public function create($body, $userId)
    {
        $this->db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)', [
            'body' => $body,
            'user_id' => $userId
        ]);
    }

    public function update($id, $body)
    {
        $this->db->query('update notes set body = :body where id = :id', [
            'id' => $id,
            'body' => $body
        ]);
    }

    public function delete($id)
    {
        $this->db->query('delete from notes where id = :id', [
            'id' => $id
        ]);
    }

}