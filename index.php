<?php

require 'Router.php';
require 'core/database.php';
include 'controllers/HomeController.php';
include 'controllers/PageController.php';
include 'controllers/AdminPageController.php';
include 'controllers/AdminUserController.php';
include 'core/helpers.php';

use \Router as Router;
use \Database as Database;
use eftec\bladeone\BladeOne;

$db = new Database();
// $db->dropTable('posts');
// $db->dropAllTables();
// $db->addUser('zac', 'Rokotomonjy');
// $db->addPost('post', 'This is my first post', 'Hey we got a fuckin post ova here', 'first-post');
// foreach( $db->retrieveAllPosts() as $post ) {
//     echo $post['title'];
//     echo '<br>';
//     // var_dump($post);
// }

// echo $db->retrievePost('first-post')['title'];
// $db->testDatabaseConnection();

// function generateStaticPage($permalink, $htmlContent) {

//     $sanitizedPermalink = preg_replace('/[^a-zA-Z0-9-_]/', '-', $permalink);
//     $filePath = __DIR__ . "/static/{$sanitizedPermalink}/meth/index.html";

//     if (strlen($filePath) > 255) {
//         throw new RuntimeException("File path exceeds maximum length: $filePath");
//     }

//     if (empty($htmlContent)) {
//         throw new InvalidArgumentException("HTML content cannot be empty.");
//     }

//     $directoryPath = dirname($filePath);
//     if (!is_dir($directoryPath)) {
//         if (!mkdir($directoryPath, 0755, true) && !is_dir($directoryPath)) {
//             throw new RuntimeException("Failed to create directory: $directoryPath");
//         }
//     }

//     if (disk_free_space(__DIR__) < strlen($htmlContent)) {
//         throw new RuntimeException("Insufficient disk space to generate static page.");
//     }

//     $file = fopen($filePath, 'c');
//     if (!$file) {
//         throw new RuntimeException("Failed to open file: $filePath");
//     }

//     if (flock($file, LOCK_EX)) {
//         fwrite($file, $htmlContent);
//         fflush($file);
//         flock($file, LOCK_UN);
//         fclose($file);

//         // file_put_contents(__DIR__ . '/logs/static_generation.log', "Generated: $filePath\n", FILE_APPEND);
//         echo "Generated static page: $filePath\n";
//     } else {
//         fclose($file);
//         throw new RuntimeException("Failed to acquire file lock for: $filePath");
//     }
// }

// $views = BASE_PATH . '/views';
// $cache = BASE_PATH . '/cache';
// $blade = new BladeOne($views, $cache, BladeOne::MODE_SLOW);


// generateStaticPage('about', $blade->run('welcome', []));

// WP Engine API credentials
// $wpengine_user = "99ee171b-25ac-43f8-bdf1-4ed784fac25b";
// $wpengine_pass = "5PUvbI64Yo8v484YAeQleEbek2aQD6hF";

// // API endpoint to list installs
// $api_url = "https://api.wpengineapi.com/v1/installs";

// // Initialize cURL
// $ch = curl_init();
// curl_setopt($ch, CURLOPT_URL, $api_url);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
// curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
// curl_setopt($ch, CURLOPT_USERPWD, "$wpengine_user:$wpengine_pass");

// // Execute request and get response
// $response = curl_exec($ch);

// // Check for cURL errors
// if (curl_errno($ch)) {
//     echo "cURL Error: " . curl_error($ch);
// } else {
//     $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

//     if ($http_code === 200) {
//         // Decode the JSON response
//         $data = json_decode($response, true);
//         // Check if 'results' exists and is an array
//         if (isset($data['results']) && is_array($data['results'])) {
//             foreach ($data['results'] as $install) {
//                 // Ensure 'name' and 'id' keys exist
//                 if (isset($install['name'], $install['id'])) {
//                     echo "Name: {$install['name']}, ID: {$install['id']} <br>";
//                 } else {
//                     echo "Invalid entry detected. Skipping...\n";
//                 }
//             }
//         } else {
//     echo "Invalid or missing 'results' in response.\n";
// }
//     } else {
//         echo "API Error: HTTP Status Code $http_code\n";
//         echo "Response: $response\n";
//     }
// }

// // Close cURL
// curl_close($ch);


$router = new Router();

$router->get('/', ['HomeController', 'index']);

$router->get('mission-control', ['AdminPageController', 'index']);

$router->get('mission-control/pages', class_method: ['AdminPageController', 'pages']);
$router->get('mission-control/posts', class_method: ['AdminPageController', 'posts']);
$router->get('mission-control/users', class_method: ['AdminPageController', 'users']);
$router->get('mission-control/page/add', class_method: ['AdminPageController', 'createPage']);
$router->get('mission-control/post/add', class_method: ['AdminPageController', 'createPost']);
$router->get('mission-control/user/add', class_method: ['AdminPageController', 'createUser']);
$router->post('mission-control/user/add', class_method: ['AdminUserController', 'create']);
$router->post('mission-control/page/add', class_method: ['AdminPageController', 'create']);

$router->get('{slug}', ['PageController', 'show']);


// $router->get('test/{first}/{second}/{third}', ['HomeController', 'test']);

$router->mitte($_SERVER['REQUEST_URI']);