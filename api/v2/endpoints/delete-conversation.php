<?php
// +------------------------------------------------------------------------+
// | @author Steves Tavares
// | @author_url 1:https://comunidade.geniushub.dev
// | @author_url 2: https://clickgd.com
// | @author_email: stevesat@gmail.com
// +------------------------------------------------------------------------+
// | GeniusHub - Plataforma de Rede Social
// | Copyright (c) 2018 WoWonder. All rights reserved.
// +------------------------------------------------------------------------+
$response_data = array(
    'api_status' => 400
);
if (empty($_POST['user_id'])) {
    $error_code    = 4;
    $error_message = 'user_id (POST) is missing';
}
if (empty($error_code)) {
    $user_id  = Wo_Secure($_POST['user_id']);
    $recipient_data = Wo_UserData($user_id);
    if (empty($recipient_data)) {
        $error_code    = 6;
        $error_message = 'Recipient user not found';
    } else {
        if (!empty($_POST['delete_type']) && $_POST['delete_type'] == 'all') {
            $my_id = $wo['user']['user_id'];
            $db->where("(`from_id` = {$user_id} AND `to_id` = '{$my_id}') OR (`from_id` = {$my_id} AND `to_id` = '{$user_id}')")->update(T_MESSAGES,[
                'deleted_one' => '1',
                'deleted_two' => '1',
            ]);
        }
    	$delete = Wo_DeleteConversation($user_id, $wo['user']['user_id']);
    	if ($delete) {
    		$response_data = array(
		        'api_status' => 200,
		        'message' => "Conversation successfully deleted."
		    );
    	}
    }
}