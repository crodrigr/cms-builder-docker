<?php 

class CurlController{

	/*=============================================
	Peticiones a la API
	=============================================*/	

	// static public function request($url,$method,$fields){

	// 	$curl = curl_init();

	// 	curl_setopt_array($curl, array(
	// 		CURLOPT_URL => 'http://localhost/api/'.$url,
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_ENCODING => '',
	// 		CURLOPT_MAXREDIRS => 10,
	// 		CURLOPT_TIMEOUT => 0,
	// 		CURLOPT_FOLLOWLOCATION => true,
	// 		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	// 		CURLOPT_CUSTOMREQUEST => $method,
	// 		CURLOPT_POSTFIELDS => $fields,
	// 		CURLOPT_HTTPHEADER => array(
	// 			'Authorization: gdfhdfhsdfyeryr34646fhdfy4564t3456fhgdy',
	// 			'Content-Type: application/json'
	// 		),
	// 	));

	// 	$response = curl_exec($curl);

	// 	 $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

	// 		if ($response === false) {
	// 			error_log("cURL Error: " . curl_error($curl));
	// 		} else {
	// 			error_log("API Response HTTP Code: " . $httpcode);
	// 			error_log("API Response RAW: " . $response);
	// 		}


	// 	curl_close($curl);
	// 	$response = json_decode($response);
	// 	return $response;

	// }
	static public function request($url, $method, $fields) {

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'http://api.pos.com/' . $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => $method,
			CURLOPT_POSTFIELDS => $fields,
			CURLOPT_HTTPHEADER => array(
				'Authorization: gdfhdfhsdfyeryr34646fhdfy4564t3456fhgdy',
				'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 ' .
                      '(KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36',
				'Accept: application/json, text/javascript, */*; q=0.01',
				'Accept-Language: en-US,en;q=0.9'
			),
		));

		$response = curl_exec($curl);
		$httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

		if ($response === false) {
			error_log("API cURL Error: " . curl_error($curl));
		}

		curl_close($curl);

		// Log del código y raw response
		error_log("API Response HTTP Code: " . $httpcode);
		error_log("API Response RAW: " . $response);

		// Decodificar JSON
		$decoded = json_decode($response);

		if (json_last_error() !== JSON_ERROR_NONE) {
			error_log("JSON Decode Error: " . json_last_error_msg());
		} else {
			error_log("API Response JSON: " . print_r($decoded, true));
		}

		return $decoded;
     }


	/*=============================================
	Peticiones a la API de ChatGPT
	=============================================*/	

	static public function chatGPT($content,$token,$org){

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://api.openai.com/v1/chat/completions',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS =>'{
		    "model": "gpt-4-0613",
		    "messages":[{"role": "user", "content": "'.$content.'"}]
		}',
		  CURLOPT_HTTPHEADER => array(
		    'Authorization: Bearer '.$token,
		    'OpenAI-Organization: '.$org,
		    'Content-Type: application/json'
		  ),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		$response = json_decode($response);
		return $response->choices[0]->message->content;

	}


}
