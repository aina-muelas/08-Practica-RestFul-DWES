<?php

namespace Http\controllers\notes;

//use Core\App;
//use Core\Database;
use Core\Validator;
use Core\Session;
//use Dao\NoteDao;
use DAO\NoteFactory;

class NotesController
{
    protected $notes;

    public function __construct()
    {
        $this->notes = NoteFactory::createDBAcces();
    }

    function index() {
//        $currentUser = Session::get('user')['id'];
//        $db = App::resolve(Database::class);
//        $notes = $db->query('select * from notes where user_id = :user_id', [
//            'user_id' => $currentUser
//        ])->get();

        view("notes/index.view.php", [
            'heading' => 'My Notes',
            // 'notes' => $notes
            'notes' => $this->notes->findByUser(Session::get('user')['id'])
        ]);
    }

    function create()
    {
        view("notes/create.view.php", [
            'heading' => 'Create Note',
            'errors' => []
        ]);
    }

    function destroy()
    {
//        $db = App::resolve(Database::class);

        $currentUserId = Session::get('user')['id'];

//        $note = $db->query('select * from notes where id = :id', [
//            'id' => $_POST['id']
//        ])->findOrFail();

        $note = $this->notes->findOrFail($_POST['id']);

        authorize($note['user_id'] === $currentUserId);

//        $db->query('delete from notes where id = :id', [
//            'id' => $_POST['id']
//        ]);

        $this->notes->delete($_POST['id']);

        header('location: /notes');
        exit();
    }

    function edit()
    {
//        $db = App::resolve(Database::class);

        $currentUserId = Session::get('user')['id'];

//        $note = $db->query('select * from notes where id = :id', [
//            'id' => $_GET['id']
//        ])->findOrFail();

        $note = $this->notes->findOrFail($_GET['id']);

        authorize($note['user_id'] === $currentUserId);

        view("notes/edit.view.php", [
            'heading' => 'Edit Note',
            'errors' => [],
            'note' => $note
        ]);
    }

    function show()
    {
//        $db = App::resolve(Database::class);

        $currentUserId = Session::get('user')['id'];

//        $note = $db->query('select * from notes where id = :id', [
//            'id' => $_GET['id']
//        ])->findOrFail();

        $note = $this->notes->findOrFail($_GET['id']);

        authorize($note['user_id'] === $currentUserId);

        view("notes/show.view.php", [
            'heading' => 'Note',
            'note' => $note
        ]);
    }

    function store()
    {
//        $db = App::resolve(Database::class);
        $errors = [];
        $currentUserId = Session::get('user')['id'];

        if (!Validator::string($_POST['body'], 1, 1000)) {
            $errors['body'] = 'A body of no more than 1,000 characters is required.';
        }

        if (!empty($errors)) {
            return view("notes/create.view.php", [
                'heading' => 'Create Note',
                'errors' => $errors
            ]);
        }

//        $db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)', [
//            'body' => $_POST['body'],
//            'user_id' => $currentUserId
//        ]);

        $this->notes->create($_POST['body'], $currentUserId);

        header('location: /notes');
        die();
    }

    function update()
    {

//        $db = App::resolve(Database::class);

        $currentUserId = Session::get('user')['id'];

// find the corresponding note
//        $note = $db->query('select * from notes where id = :id', [
//            'id' => $_POST['id']
//        ])->findOrFail();

        $note = $this->notes->findOrFail($_POST['id']);

// authorize that the current user can edit the note
        authorize($note['user_id'] === $currentUserId);

// validate the form
        $errors = [];

        if (!Validator::string($_POST['body'], 1, 1000)) {
            $errors['body'] = 'A body of no more than 1,000 characters is required.';
        }

// if no validation errors, update the record in the notes database table.
        if (count($errors)) {
            return view('notes/edit.view.php', [
                'heading' => 'Edit Note',
                'errors' => $errors,
                'note' => $note
            ]);
        }

//        $db->query('update notes set body = :body where id = :id', [
//            'id' => $_POST['id'],
//            'body' => $_POST['body']
//        ]);

        $this->notes->update($_POST['id'], $_POST['body']);

// redirect the user
        header('location: /notes');
        die();
        
    }
}