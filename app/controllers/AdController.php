<?php
require_once __DIR__ . '/../models/ad.php';
require_once __DIR__ . '/../models/Category.php';

class AdController
{
    private static function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }


    public static function create()
    {
        self::requireLogin();

	//echo "<pre>";
        //var_dump($_SERVER['REQUEST_METHOD']);
        //var_dump($_POST);
    	//var_dump($_FILES);
    	//die("STOP");

        $categories = Category::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $price = floatval($_POST['price']);
            $delivery = $_POST['delivery'];
            $category_id = intval($_POST['category_id']);

            // VALIDATION
            if (strlen($title) < 5 || strlen($title) > 30) {
                $error = "Title must be 5–30 characters";
            } elseif (strlen($description) < 5 || strlen($description) > 200) {
                $error = "Description must be 5–200 characters";
            } elseif ($price <= 0) {
                $error = "Invalid price";
            }elseif (!empty($_FILES['photos']['name'][0]) && count($_FILES['photos']['name']) > 5) {
        	        $error = "Maximum 5 photos allowed";
            }
            if (!$error) {
                $adId = Ad::create([
                    'user_id' => $_SESSION['user_id'],
                    'category_id' => $category_id,
                    'title' => $title,
                    'description' => $description,
                    'price' => $price,
                    'delivery' => $delivery
                ]);	

		$uploadDir = __DIR__ . '/../../public/uploads/ads/';
		if (!is_dir($uploadDir)) {
    			mkdir($uploadDir, 0777, true);
		}

		// PHOTO UPLOAD
                if (!empty($_FILES['photos']['name'][0])) {

                    $count = count($_FILES['photos']['name']);
                    if ($count > 5) {
                        $error = "Maximum 5 photos allowed";
                    } else {
                        for ($i = 0; $i < $count; $i++) {
                            $tmp = $_FILES['photos']['tmp_name'][$i];
                            $name = $_FILES['photos']['name'][$i];
                            $size = $_FILES['photos']['size'][$i];

                            if ($size > 200 * 1024) continue;

                            $type = mime_content_type($tmp);
                            if ($type !== 'image/jpeg') continue;

                            $filename = uniqid() . '.jpg';
			    move_uploaded_file(
    				$tmp,
    				$uploadDir . $filename
			    );
                            Ad::addPhoto($adId, $filename);
                        }
                    }
                }

                header("Location: index.php");
                exit;
            }
        }

        require __DIR__ . '/../views/ads/create.php';
    }

public static function list()
{
    $categoryId = intval($_GET['category_id']);
    require_once __DIR__ . '/../models/ad.php';

    $ads = Ad::byCategory($categoryId);
    require __DIR__ . '/../views/ads/list.php';
}

public static function show()
{
    $id = intval($_GET['id']);
    $ad = Ad::find($id);
    $photos = Ad::photos($id);

    require __DIR__ . '/../views/ads/show.php';
}

public static function delete()
{

    self::requireLogin();

    $adId = intval($_GET['id']);
    $userId = $_SESSION['user_id'];

    Ad::deleteByOwner($adId, $userId);

    header("Location: index.php?action=my_ads");
    exit;
}

}
