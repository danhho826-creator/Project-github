<h1>Danh sách công việc</h1>

@if(count($tasks))
số lượng công việc là : {{ count($tasks) }}
tạo công việc mới 
<br/>
<a href="/tasks/create">Tạo công việc</a>
<br/>

@forelse($tasks as $task)
    <div>
    <p> 
        <a href="/tasks/{{$task->id}}">{{$task->title}}, {{$task->description}}</a>
        <a href="{{ route('tasks.edit', ['id'=>$task->id])}}">Edit</a>
     </p>
       
    </div>
    @empty
    <div>Không có công việc nào</div>
    @endforelse
    @endif


