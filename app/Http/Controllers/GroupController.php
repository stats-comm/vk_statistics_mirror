<?php

namespace App\Http\Controllers;

use App\Models\groups;
use Error;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use PHPUnit\Framework\MockObject\Rule\Parameters;

use function App\Helpers\connect_to_api;

class GroupController extends Controller
{
    public function index(){
        DB::connection();
        //$groups = new groups();
        $groups = DB::select('select * from laravel.groups;');
        return view('home', ['name_page' => 'StartPage', 'groups' => $groups]);
    }


    // добавить новую группу 
    public function store(Request $request){
        $validation_response = $request->validate([
            'url_brand' => 'required|min:4'
        ]);         

        $url_brand = '1' . $request->url_brand;
               
        if ( strpos($url_brand, 'https' ) ==  false ) {
            $id_group = $request->url_brand;
        } else /*if (strpos($url_brand, 'https' ) ==  1)*/ {
            $id_group = str_replace("1https://vk.com/", "", $url_brand);
        } 
        $name = $request->name_group;
        $response_members   = connect_to_vk_api("groups.getMembers", "group_id", $id_group);
        $result_members     = json_decode($response_members[0]);
        try{
            
            $subscribers = $result_members->response->count;
            $result_writing_group = write_to_db('laravel.groups', ['group_id', $id_group], ['name' => $name, 'link' => $response_members[1],'group_id' => $id_group, 'timestamp' => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours'))]);
            $message = $result_writing_group[0];
        } catch (Error $error) {
        
            $message = ['message' => 'не удалось спарсить количество групп', "status" => false];
        
        }
        
        $response_posts     = connect_to_vk_api("wall.get", "domain", $id_group, 40, 'all');
        $result_posts       = json_decode($response_posts[0])->response->items;        
        try {

            $likes = $reposts = $views = $comments = 0;
            foreach ($result_posts as $now_post) {
                
                // Добавить ограничение по дате 

                $likes          += $now_post->likes->count;
                $reposts        += $now_post->reposts->count;
                $views          += $now_post->views->count;
                $comments       += $now_post->comments->count;

            }
            $data = [
                "likes"         => $likes,
                "reposts"       => $reposts,
                "views"         => $views,
                "cnt_comments"  => $comments,
                "subscribers"   => $subscribers,
                "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                "group_id"      => $result_writing_group[1]
            ];
            
            $result_writing_posts = write_to_db("laravel.posts", ["group_id", $result_writing_group[1]], $data);
            $message += $result_writing_posts[0]; 

            //dd($result_writing_posts);
        }
        catch (Error $error)
        {  
            dd('error');
        }

        //DB::insert('insert into groups (name, link, group_id) values (?, ?, ?)', ); // вставка группы
        //DB::insert('insert into posts (likes, reposts, views, comments, group_id) values (?, ?, ?, ?, ?)', [$likes, $reposts, $views, $comments, ]); 
        $groups = DB::select("select * from laravel.groups");
        return redirect('groups')->with(['name_page' => 'StartPage', 'groups' => $groups, 'message' => $message]);
    }

    // удалить группу
    public function delete($id_group){
        
        $deleted_posts = DB::table('laravel.posts')->where('group_id', $id_group)->delete();
        $deleted_group = DB::table('laravel.groups')->where('id', $id_group)->delete();
        $groups = DB::select("select * from laravel.groups");
        
        
        $message = ['message' => 'Данные Удалены', "status" => true];
        return redirect('groups')->with(['name_page' => 'StartPage', 'groups' => $groups, 'message' => $message, 'deleted' => $deleted_group]);
    }
}
