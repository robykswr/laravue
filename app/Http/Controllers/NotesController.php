<?php

namespace App\Http\Controllers;

use App\Models\Notes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotesController extends Controller
{
    public function index(){
        $data = Notes::all();

        return response()->json($data);
    }

    public function getid($id){
        $data = Notes::find($id);

        return response()->json($data);
    }

    public function store(Request $request){
        $validate = Validator::make($request->all(),[
            'title' => 'min:3|required',
            'content' => 'required'
        ]);

        if($validate->fails()){
            return response()->json([
                'failed' => true,
                'data' => $validate
            ]);
        }

        

        $data = Notes::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json([
            "success" => true,
            "message" => "Note created", 
             "data" => $data
        ]);
    }

    public function update(Request $request, $id){
        $validate = Validator::make($request->all(),[
            'title' => 'min:3|required',
            'content' => 'required'
        ]);

        if($validate->fails()){
            return response()->json([
                'data' => $validate
            ]);
        }

        $data = Notes::where('id',$id)->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json([
            "success" => true,
            "message" => "Note updated", 
             "data" => $data
        ]);
    }

    public function destroy($id) {
        Notes::where('id',$id)->delete();

        return response()->json([
            "success" => true,
            "message" => "Note destoy", 
        ]);
    }
}
