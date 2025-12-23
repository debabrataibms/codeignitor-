<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Gallery;
use App\Models\ServiceCategori;
use App\Models\Servicesubcategories;
use App\Models\Contact;
use App\Models\Appointment;

class AdminController extends BaseController
{
    // public function index()
    // {
    //     return view("login");
    // }

    public function dashboard()
    {
       // Contact
        $contactModel = new Contact();
        $data['contactMessages'] = $contactModel
            ->orderBy('id', 'DESC')
            ->findAll(5);

        $data['contactUnread'] = $contactModel
            ->where('is_read', 0)
            ->countAllResults();

        // Appointment
        $appointmentModel = new Appointment();
        $data['appointmentMessages'] = $appointmentModel
            ->orderBy('id', 'DESC')
            ->findAll(5);

        $data['appointmentUnread'] = $appointmentModel
            ->where('is_read', 0)
            ->countAllResults();

            return view('dashboard', $data);
    }

    //Gallery Methods 
    public function gallery(){
        $gallery = new Gallery();
        $data['images'] = $gallery->orderBy('id', 'DESC')->paginate(5);
        $data['pager'] = $gallery->pager;

            return view('gallery', $data);
    }

    public function addgallery(){
        return view('add-gallery');
    }

    private function createSlug($string)
    {
        $slug = strtolower($string);
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        return trim($slug, '-');
    }

    public function saveGallery()
    {
        $gallery = new Gallery();

        $type  = $this->request->getPost('type');
        $title = $this->request->getPost('title');
        $slug  = $this->createSlug($title);

        $newName = null;
        if ($type === 'image') {

            $image = $this->request->getFile('image_file');

            if ($image->isValid() && !$image->hasMoved()) {
                $newName = $image->getRandomName();
                $image->move(ROOTPATH . 'public/uploads/gallery', $newName);
            }

            $data = [
                'type'       => 'image',
                'title'      => $title,
                'slug'       => $slug,
                'image_file' => $newName,
                'video_url'  => null
            ];

        } else {

            $data = [
                'type'       => 'video',
                'title'      => $title,
                'slug'       => $slug,
                'image_file' => null,
                'video_url'  => $this->request->getPost('video_url')
            ];
        }

        $gallery->insert($data);

        return redirect()->to(base_url('admin/gallery'))->with('success', 'Gallery item saved successfully');
    }

    public function deleteGallery($id)
    {
        $galleryModel = new Gallery();

        $gallery = $galleryModel->find($id);

        if (!$gallery) {
            return redirect()->back()->with('error', 'Data not found');
        }

        if ($gallery['type'] === 'image' && !empty($gallery['image_file'])) {
            $imagePath = ROOTPATH . 'public/uploads/gallery/' . $gallery['image_file'];

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $galleryModel->delete($id);

        return redirect()->to(base_url('admin/gallery'))->with('success', 'Gallery item deleted successfully');
    }

    //Services Categories & Sub-Categories
    private function createUniqueSlug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        $slug = trim($slug, '-');

        $model = new \App\Models\serviceCategori();

        $originalSlug = $slug;
        $count = 1;

        while ($model->where('slug', $slug)->first()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    public function serviceCategories()
    {
        $category = new ServiceCategori();

        $data['data'] = $category
            ->orderBy('id', 'DESC')
            ->paginate(5);   // per page 5

        $data['pager'] = $category->pager;

        return view('servicescategories', $data);
    }

    public function addService(){
        return view('add-service');
    }

    public function storeCategory(){
        $model = new serviceCategori();
        $name = $this->request->getPost('name');
        $slug  = $this->createUniqueSlug($name);
        
        $image = $this->request->getFile('image');
        $imageName = null;

        if ($image && $image->isValid()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/categories', $imageName);
        }

        $model->insert([
            'name' => $name,
            'slug'  => $slug,
            'image' => $imageName
        ]);

        return redirect()->to(base_url('admin/service/categories'))->with('success', 'Service Name added Successfully'); 
    }

    public function editCategory($slug){
        $model = new serviceCategori();

        $category = $model->where('slug', $slug)->first();

        if (!$category) {
            return redirect()->back()->with('error', 'Category not found');
        }

        return view('edit-category', [
            'category' => $category
        ]);
    }

    public function updateCategory($slug)
    {
        $model = new serviceCategori();

        $category = $model->where('slug', $slug)->first();

        if (!$category) {
            return redirect()->back()->with('error', 'Category not found');
        }

        $name = $this->request->getPost('name');

        // image handle
        $image = $this->request->getFile('image');
        $imageName = $category['image']; // default old image

        if ($image && $image->isValid() && !$image->hasMoved()) {

            // delete old image
            if (!empty($category['image']) && file_exists('uploads/categories/' . $category['image'])) {
                unlink('uploads/categories/' . $category['image']);
            }

            $imageName = $image->getRandomName();
            $image->move('public/uploads/categories', $imageName);
        }

        $model->update($category['id'], [
            'name'  => $name,
            'image' => $imageName
        ]);

        return redirect()
            ->to(base_url('admin/service/categories'))
            ->with('success', 'Service Name updated successfully');
    }

    public function deleteCategory($id)
    {
        $category = new ServiceCategori();

        $categories = $category->find($id);

        if (!$categories) {
            return redirect()->back()->with('error', 'Data not found');
        }

        if ($categories['image'] && !empty($categories['image'])) {
            $imagePath = ROOTPATH . 'public/uploads/categories/' . $categories['image'];

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $category->delete($id);

        return redirect()->back()->with('success', 'Service Name deleted successfully');
    }

    private function subcategorySlug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        $slug = trim($slug, '-');

        $model = new \App\Models\Servicesubcategories();

        $originalSlug = $slug;
        $count = 1;

        while ($model->where('slug', $slug)->first()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    public function viewsubcategory()
    {
        $model = new Servicesubcategories();

        $data['services_subcategories'] = $model
            ->select('services_subcategories.*, services_categories.name as category_name')
            ->join(
                'services_categories',
                'services_categories.id = services_subcategories.category_id'
            )
            ->orderBy('services_subcategories.id', 'DESC')
            ->paginate(10);  // per page 5

        $data['pager'] = $model->pager;

        return view('sub-category', $data);
    }

    public function addSubcategory(){
        $category = new serviceCategori();
        $data = $category->orderBy('id', 'DESC')->findAll();
        return view('add-sub-categories', compact('data'));
    }

    public function stoteSubcategories(){
        $model = new Servicesubcategories();
        $name = $this->request->getPost('name');
        $category_id = $this->request->getPost('category_id');
        $slug  = $this->subcategorySlug($name);
        $image = $this->request->getFile('image');
        $imageName = null;
        if ($image && $image->isValid()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/subcategories', $imageName);
        }
        $model->insert([
            'category_id' => $category_id,
            'name'        => $name,
            'slug'        => $slug,
            'image'       => $imageName,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(base_url('admin/service/sub-categories'))->with('success', 'Service List added Successfully');
    }

    public function editsubCategory($slug){
        $subModel = new Servicesubcategories();
        $catModel = new serviceCategori();

        $subcategory = $subModel->where('slug', $slug)->first();

        if (!$subcategory) {
            return redirect()->back()->with('error', 'Sub Category not found');
        }

        $categories = $catModel->findAll();

        return view('edit-subcategory', [
            'subcategory' => $subcategory,
            'categories'  => $categories
        ]);
    }

    public function updateSubcategories($slug){
        $model = new Servicesubcategories();

        // find subcategory by slug
        $subcategory = $model->where('slug', $slug)->first();

        if (!$subcategory) {
            return redirect()->back()->with('error', 'Sub Category not found');
        }

        $category_id = $this->request->getPost('category_id');
        $name        = $this->request->getPost('name');

        // image handling
        $image = $this->request->getFile('image');
        $imageName = $subcategory['image']; // old image default

        if ($image && $image->isValid() && !$image->hasMoved()) {

            // delete old image
            if (!empty($subcategory['image']) &&
                file_exists(FCPATH . 'public/uploads/subcategories/' . $subcategory['image'])) {

                unlink(FCPATH . 'public/uploads/subcategories/' . $subcategory['image']);
            }

            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'public/uploads/subcategories', $imageName);
        }

        // update DB
        $model->update($subcategory['id'], [
            'category_id' => $category_id,
            'name'        => $name,
            'image'       => $imageName
        ]);

        return redirect()
            ->to(base_url('admin/service/sub-categories'))
            ->with('success', 'Service Name List updated successfully');
    }

    public function deleteSubcategories($id){
        $model = new Servicesubcategories();
        $subcategories = $model->find($id);
        if(!$subcategories){
            return redirect()->back()->with('error', 'Data not found');
        }
        if (!empty($subcategories['image'])) {
            $path = ROOTPATH . 'public/uploads/subcategories/' . $subcategories['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $model->delete($id);

        return redirect()->back()->with('success', 'Service Name List deleted successfully');
    }

    //view user contact messages
   public function viewMessage($page = 1)
    {
        $contactModel = new Contact();
        $perPage = 10;

        // Paginated contact messages
        $data['messages'] = $contactModel
            ->orderBy('id', 'DESC')
            ->paginate($perPage, 'default', $page);

        // Pager
        $data['pager'] = $contactModel->pager;

        // Unread count (notification badge)
        $data['unreadCount'] = $contactModel
            ->where('is_read', 0)
            ->countAllResults();

        return view('contact-view', $data);
    }

    public function viewSingleMessage($slug)
    {
       $contactModel = new Contact();

        $message = $contactModel->where('slug', $slug)->first();

        if (!$message) {
            return redirect()
                ->to(base_url('admin/contacts/view'))
                ->with('error', 'Message not found');
        }

        // Only update if unread
        if ($message['is_read'] == 0) {
            $contactModel->update($message['id'], [
            'is_read' => 1]);
        }

        return view('message-details', ['message' => $message]);
    }

    public function deleteMessage($id){
        $messageModel = new Contact();
        $message = $messageModel->find($id);
        if(!$message){
            return redirect()->back()->with('error', 'Data not found');
        }
        $messageModel->delete($id);
        return redirect()->back()->with('success', 'Message deleted successfully');
    }

    //Appointment Methods
    public function appointment($page = 1)
    {
        $appointmentModel = new Appointment();
        $perPage = 10; 

        // Paginated results
        $data['messages'] = $appointmentModel
            ->orderBy('id', 'DESC')
            ->paginate($perPage, 'default', $page);

        // Pager object
        $data['pager'] = $appointmentModel->pager;

        // Unread count for notification badge
        $data['unreadCounts'] = $appointmentModel
            ->where('is_read', 0)
            ->countAllResults();

        return view('appointment', $data);
    }

    public function singelAppointment($slug){
        $appointmentModel = new Appointment();
        $message = $appointmentModel->where('slug', $slug)->first();

        if (!$message) {
            return redirect()
                ->to(base_url('admin/appointment'))
                ->with('error', 'Appointment not found');
        }

        // Only update if unread
        if ($message['is_read'] == 0) {
            $appointmentModel->update($message['id'], [
            'is_read' => 1]);
        }

        return view('appointmentview', ['message' => $message]);
    }

    public function deleteAppointment($id){
        $messageModel = new Appointment();
        $message = $messageModel->find($id);
        if(!$message){
            return redirect()->back()->with('error', 'Data not found');
        }
        $messageModel->delete($id);
        return redirect()->back()->with('success', 'Appointment deleted successfully');
    }
}
