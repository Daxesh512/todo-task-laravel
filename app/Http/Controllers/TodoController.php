<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::paginate(3);


        return view('todo.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TodoRequest $request)
    {

        Todo::create([
            'title' => $request->title,
            'content' => $request->content,
            'is_completed' => 0
        ]);

        $request->session()->flash('alert-success', 'Todo created successfully');

        return to_route('todos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::find($id);
        if (!$todo) {
            request()->session()->flash('error', 'Unable to locate the todo');
            return to_route('todo.index')->withErrors([
                'error' => 'Unable to locate the todo'
            ]);
        }

        return view('todo.view', ['todo' => $todo]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $todo = Todo::find($id);
        if (!$todo) {
            request()->session()->flash('error', 'Unable to locate the todo');
            return to_route('todo.index')->withErrors([
                'error' => 'Unable to locate the todo'
            ]);
        }

        return view('todo.edit', ['todo' => $todo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TodoRequest $request)
    {
        $todo = Todo::find($request->todo_id);
        if (!$todo) {
            request()->session()->flash('error', 'Unable to locate the todo');
            return to_route('todo.index')->withErrors([
                'error' => 'Unable to locate the todo'
            ]);
        }


        $todo->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_completed' => $request->is_completed
        ]);

        $request->session()->flash('alert-info', 'Todo updated successfully');
        return to_route('todos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,string $id)
    {
        $todo = Todo::find($id);
        $todo->delete();

        $request->session()->flash('alert-danger', 'Todo Deleted successfully');

        return to_route('todos.index');
    }
}
