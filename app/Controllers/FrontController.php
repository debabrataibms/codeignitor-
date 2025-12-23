<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Contact;
use App\Models\Appointment;
use App\Models\Gallery;
use App\Models\ServiceCategori;
use App\Models\servicesubcategories;

class FrontController extends BaseController
{
    // public function index()
    // {
        
    // }

    public function home(){
        return view('public/pages/home');
    }

    public function aboutus(){
        return view('public/pages/about-us');
    }

    public function service(){
        $service = new ServiceCategori();
        $servicecategory['categori'] = $service->findAll();
        return view('public/pages/service', $servicecategory);
    }

    public function gallery(){
        $galleryview = new Gallery();
        $data['images'] = $galleryview->orderBy('id', 'DESC')->findAll();
        return view('public/pages/gallery', $data);
    }

    public function contactus(){
        return view('public/pages/contact');
    }

    public function appointment(){
        return view('public/pages/appointment');
    }

    public function sendMessage()
    {
        helper('text');

        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Name is required',
                    'min_length' => 'Name must be at least 3 characters',
                ],
            ],

            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email is required',
                    'valid_email' => 'Please enter a valid email address',
                ],
            ],

            'phone' => [
                // only numbers + exactly 10 digits
                'rules'  => 'required|numeric|exact_length[10]',
                'errors' => [
                    'required'      => 'Phone number is required',
                    'numeric'       => 'Phone number must contain only digits',
                    'exact_length'  => 'Phone number must be exactly 10 digits',
                ],
            ],

            'subject' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Subject is required',
                    'min_length' => 'Subject must be at least 3 characters',
                ],
            ],

            'message' => [
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => 'Message is required',
                    'min_length' => 'Message must be at least 5 characters',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->to(site_url('contact-us'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $contact = new Contact();
        $subject = $this->request->getPost('subject');
        $contact->insert([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'subject' => $subject,
            'slug'    => url_title($subject, '-', true),
            'message' => $this->request->getPost('message'),
            'is_read' => 0,
        ]);

        return redirect()
            ->to(site_url('contact-us'))
            ->with('success', 'Message sent successfully! We will contact you soon.');
    }

    public function Bookappointment(){
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Name is required',
                    'min_length' => 'Name must be at least 3 characters',
                ],
            ],

            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email is required',
                    'valid_email' => 'Please enter a valid email address',
                ],
            ],

            'phone' => [
                // only numbers + exactly 10 digits
                'rules'  => 'required|numeric|exact_length[10]',
                'errors' => [
                    'required'      => 'Phone number is required',
                    'numeric'       => 'Phone number must contain only digits',
                    'exact_length'  => 'Phone number must be exactly 10 digits',
                ],
            ],

            'subject' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Subject is required',
                    'min_length' => 'Subject must be at least 3 characters',
                ],
            ],

            'date' => [
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'    => 'Appointment date is required',
                    'valid_date'  => 'Please select a valid date',
                ],
            ],
           

            'message' => [
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => 'Message is required',
                    'min_length' => 'Message must be at least 5 characters',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->to(site_url('appointment'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $contact = new Appointment();
        $subject = $this->request->getPost('subject');
        $contact->insert([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'subject' => $subject,
            'slug'    => url_title($subject, '-', true),
            'message' => $this->request->getPost('message'),
            'date' => $this->request->getPost('date'),
        ]);

        return redirect()
            ->to(site_url('appointment'))
            ->with('success', 'Appointment sent successfully! We will contact you soon.');
    }

    public function serviceDetails($slug){
        $category = new ServiceCategori();
        $subcategory = new servicesubcategories();

        $categoriModel = $category->where('slug', $slug)->first();
        if(!$categoriModel){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $subCategori = $subcategory->where('category_id', $categoriModel['id'])->findAll();

        return view('public/pages/servicedetils', [
            'category' => $categoriModel,
            'subcategories' => $subCategori
        ]);
    }

}
