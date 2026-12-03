<?php

class home extends Controller
{   

  public function index($name = '')
{
    $users = User::all();
    $page = (int) ($_GET['page'] ?? 1);

    if ($page < 1) {
        $page = 1;
    }
    $perPage = 10;
    $offset = ($page - 1) * $perPage;
    $totalUsers = count($users);
    $totalPages = ceil($totalUsers / $perPage);
    $users = $users->slice($offset, $perPage);
    $this->view('home/index', ['users' => $users, 'totalPages' => $totalPages, 'currentPage' => $page]);
}

    public function create($username = '', $email = '')
{
    User::create([
        'username' => $username,
        'email' => $email
    ]);

    header('Location: /MVC%20tu%20code%20tay/Public/home/index');
    exit;
}

   public function edit($id = '')
{
    $user = User::findOrFail($id);

    $this->view('home/edit', [
        'user' => $user
    ]);
}

public function update($id = '')
{
    $user = User::findOrFail($id);

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        exit('Vui lòng nhập tên và email hợp lệ.');
    }

    $user->update([
        'username' => $username,
        'email' => $email
    ]);

    header('Location: /MVC%20tu%20code%20tay/Public/home/index');
    exit;
}

public function delete($id = '')
{
    $user = User::findOrFail($id);
    $user->delete();

    header('Location: /MVC%20tu%20code%20tay/Public/home/index');
    exit;
}
public function find($search = '')
{
    $search = trim($_GET['search'] ?? '');
    $id = trim($_GET['id'] ?? '');
    if ($id !== '') {
        $user = User::find($id);
        if ($user) {
            $this->view('home/index', ['users' => [$user], 'currentPage' => 1, 'totalPages' => 1]);
        } else {
            $this->view('home/index', ['users' => [], 'currentPage' => 1, 'totalPages' => 1]);
        }
        return;
    }
    if ($search === '') {
        header('Location: /MVC%20tu%20code%20tay/Public/home/index');
        exit;
    }
    $page = (int) ($_GET['page'] ?? 1);

    if ($page < 1) {
         $page = 1;
    }

    $perPage = 10;
    $users = User::where('username', 'LIKE', '%' . $search . '%')
                 ->get();

    $totalUsers = count($users);
    $totalPages = (int) ceil($totalUsers / $perPage);
    if ($page > $totalPages) {
            $page = 1;
        }
    
        $offset = ($page - 1) * $perPage;
        $users = $users->slice($offset, $perPage);
                 
    $this->view('home/index', ['users' => $users, 'totalPages' => $totalPages, 'currentPage' => $page]);
   
}   

}