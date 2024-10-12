<?php
//App/Helpers/helper.php

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

// плоучение токена https://oauth.vk.com/authorize?client_id=51444563&display=page&redirect_uri=https://oauth.vk.com/blank.html&scope=wall, offline, group&response_type=token&v=5.131
// https://api.vk.com/method/wall.get?domain=cardsandcare&count=40&filter=all&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137
// https://api.vk.com/method/wall.get?domain=cardsandcare&count=40&filter=all&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137
// https://api.vk.com/method/groups.getMembers?group_id=incident22&count=0&filter=all&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137  

// $now_url_for_posts = "https://api.vk.com/method/wall.get?domain=" . $id_group . "&count=40&filter=all&v=5.131&access_token=" . $acsess_token;
// $now_url_for_group = "https://api.vk.com/method/groups.getMembers?group_id=" . $id_group . "&count=0&filter=&v=5.131&access_token=" . $acsess_token;

if (! function_exists("connect_to_vk_api")) {
    function connect_to_vk_api ($method, $name_param, $id_group, $count = 0, $filter='') {
        
        // получать токен тек пользователя из БД
        $acsess_token = "vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137";
        $now_url = "https://api.vk.com/method/" . $method . "?" . $name_param . "=" . $id_group . "&count=" . $count . "&filter=" . $filter . "&v=5.131&access_token=" . $acsess_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $now_url);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 YaBrowser/24.7.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        
        $response = curl_exec($ch); 
        curl_close($ch); 
        return [$response, $now_url];
    }
}

if (! function_exists("write_to_db")) {
    function write_to_db ($table, $search_field /*имя поля и значение для наличия записи*/, $data/*данные в запись*/) {

        $request = DB::table($table)
            ->where($search_field[0], $search_field[1])->first();
        
        if ($request == null) {
        
            DB::table($table)->insert($data);
            $request = DB::table($table)
                ->where($search_field[0], $search_field[1])->first();
            return [['message' => 'Данные добавлены', "status" => true], "group_id" => $request->id];
        
        } else {
        
            DB::table($table)->where('id', $request->id)->update($data);
            return [['message' => 'Данные обновлены', "status" => true], $request->id];
        
        }   
    }
}