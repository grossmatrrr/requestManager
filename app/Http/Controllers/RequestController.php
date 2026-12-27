<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class RequestController extends Controller
{
    public function index()
    {
        $uri = 'http://api.co/api/crud/';
        $client = new Client;
        $client = $client->get($uri);
        $content = $client->getBody()->getContents();
        $item = json_decode($content);

        return view('index')->with(compact('item'));
    }

    public function store(Request $request) {

        // clean the inputs
        $validator = Validator::make($request->all(), [
            'item' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0']
        ]);

        // error if validation fail
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the highlighted fields.');
        }

        // the validation
        $validated = $validator->validated();

        $uri = 'http://api.co/api/crud/';
        $client = new Client();
        $client->post($uri, [
            'form_params' => [
                'item' => $validated['item'],
                'price' => $validated['price']
            ]
        ]);

        return back()->with('success', 'Item has been added');

    }


    public function update(Request $request, int $id) {
        // validate inputs
        $validator = Validator::make($request->all(), [
            'item' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0']
        ]);



        // handle validation error
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('edit_id', $id)
                ->with('error', "Please fill in the missing field(s)");
        }

        $pass = $validator->validate();

        // find the id
        $uri = 'http://api.co/api/crud/' . $id;
        $client = new Client();
        $client->put($uri, [
            'form_params' => [
                'item' => $pass['item'],
                'price' => $pass['price']
            ]
        ]);
        return back()->with('success', "item updated successfully");
    }



    public function delete(int $id) {

        $uri = "http://api.co/api/crud/" . $id;
        $client = new Client;
        $client->delete($uri);
        return back();

    }
}
