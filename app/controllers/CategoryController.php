<?php
// app/controllers/CategoryController.php
class CategoryController {
    private $categoryModel;
    private $listingModel;
    private $photoModel;
    
    public function __construct() {
        $this->categoryModel = new Category();
        $this->listingModel = new Listing();
        $this->photoModel = new Photo();
    }
    
    public function show($id) {
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            Session::setFlash('error', 'Catégorie introuvable');
            header('Location: /');
            exit;
        }
        
        // Pagination
        $page = $_GET['page'] ?? 1;
        $page = max(1, (int)$page);
        
        $listings = $this->listingModel->getByCategory($id, $page);
        $totalListings = $this->listingModel->countByCategory($id);
        $totalPages = ceil($totalListings / 10);
        
        require __DIR__ . '/../views/listings/list.php';
    }
}
?>