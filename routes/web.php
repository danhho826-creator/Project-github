<?php

use App\Models\Task;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home') ;

Route::get('/shop', [HomeController::class, 'shop'])->name('shop') ;

route :: get('tasks/', function (){
    $tasks = Task::latest()->get();
    return view('tasks', ['tasks' => $tasks]) ; 
}
);  

route :: get('tasks/create', function () {
    return view('create') ; 
}
) -> name('tasks.create') ;


Route :: get('tasks/{id}', function ($id) {
    $Task = task::findOrFail($id) ;
    return view('show', ['task' => $Task]) ;
}) -> name('tasks.show') ;

// tạo 1 trang home có menu ( trang chủ, liên hệ, sản phẩm)
// khi bấm vào liên hệ thì hiển thị thông tin liên hệ
// khi bấm vào sản phẩm thì hiển thị danh sách sản phẩm (tạo 1 mảng sản phẩm trong route)
route :: get('home', function () {
    return view('home') ; 
}
);
route :: get('contact', function () {
    return view('contact') ; 
}
);
route :: get('products', function () {
    $products = [
        'Product 1',    
        'Product 2',
        'Product 3',
    ];
    return view('products', ['products' => $products]) ; 
}
);  

route ::get('/tasks1/create', function () {
    return view('create') ; 
}) -> name('tasks.create') ;




route::post('/tasks', function (Request $request) {
    $data = $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]) ;        
    // Xử lý dữliệu và lưu vào cơ sở dữ liệu
    $task = new Task();
    $task->title = $data['title'];
    $task->description = $data['description'];
    $task ->save() ;
    return redirect()->route('tasks.show', ['id' => $task->id])
    ->with('success', 'Công việc đã được tạo thành công!');
}) -> name('tasks.store') ;

route::get('/tasks/{id}/edit', function (Task $id) {
    return view('edit', ['task' => $id]);
}) -> name('tasks.edit') ;

Route::put('/tasks/{task}', function (Request $request, Task $task) {
    $task->update($request->validate([
        'title' => 'required',
        'description' => 'required',
    ])) ;
    return redirect()->route('tasks.show', ['id' => $task->id])
        ->with('success', 'Công việc đã được cập nhật thành công!');
}) -> name('tasks.update') ;


Route::resource('authors', AuthorController::class)
    ->only(['index','create','store','show']);

Route ::get('/login', [AuthController::class, 'loginForm'])->name('login') ;

route::post('/login',[AuthController::class, 'login']);
route::post('/logout',[AuthController::class, 'logout'])-> name('logout');


route::middleware(['auth']) ->group(function(){
    route::get('/dashboard',function(){
    return view('admin.dashboard') ;
}) -> name('admin.dashboard') ;
    Route::resource('authors', AuthorController::class)
    ->only(['index','create','store','show'])->names('admin.authors');  
    Route::resource('users', UserController::class)
    ->only(['index','create','store','show','edit','update','destroy'])
    ->names('admin.users');
    Route::resource('categories', CategoryController::class)
    ->only(['index','create','store','show','edit','update','destroy'])
    ->names('admin.categories');
    Route::resource('books', BookController::class)
    ->only(['index','create','store','show','edit','update','destroy'])
    ->names('admin.books');
    });
