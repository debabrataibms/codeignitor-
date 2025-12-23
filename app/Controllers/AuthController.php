<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\RestPassword;

class AuthController extends BaseController
{
    public function index()
    {
        return view("auth/login");
    }

    // public function register(){
    //     return view('auth/register');
    // }

    // public function storeuser(){
    //     $model = new UserModel();
    //     $data = [
    //         'name' => $this->request->getPost('name'),
    //         'email' => $this->request->getPost('email'),
    //         'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
    //     ];

    //     $model->insert($data);
    //     return redirect()->to(base_url('/'))->with('success', 'Sign Up Successful. Please Sign In.');
    // }

    public function signIn(){
       helper(['form']);

        // Validation rules
        $rules = [
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email is required',
                    'valid_email' => 'Please enter a valid email address',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password is required',
                    'min_length' => 'Password must be at least 6 characters',
                ],
            ],
        ];

        //  Validate input
        if (! $this->validate($rules)) {
            return redirect()
                ->to(base_url('admin/signin'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Check user credentials
        $model = new UserModel();
        $user  = $model->where('email', $this->request->getPost('email'))->first();

        if (! $user || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()
                ->to(base_url('admin/signin'))
                ->withInput()
                ->with('error', 'Invalid email or password');
        }

        // Login success
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'isLoggedIn' => true,
        ]);

        return redirect()
            ->to(base_url('admin/dashboard'))
            ->with('success', 'Login Successful');
    }

    public function signOut(){
        session()->destroy();
        return redirect()->to(base_url('admin/signin'))->with('success', 'Sign Out Successful.');
    }

    //Reset Password View
    public function resetpasswordview(){
        return view('auth/reset-password');
    }

    public function resetLink(){
        $email =$this->request->getPost('email');
        $model = new UserModel();
        $user = $model->where('email', $email)->first();
        if(!$user){
            return redirect()->back()->with('error', 'Email not found');
        }

        $token = bin2hex(random_bytes(32));
        $reset = new RestPassword();
        $reset->insert([
            'email' => $email,
            'token' => $token

        ]);

        // $resetLink = base_url('/reset-password/'.$token);

        // dd("Password reset link (send via email): ".$resetLink);
       return redirect()->to(base_url('/forgot-password/new/' . $token))->with('success', 'Password reset link has been sent to your email address.');
    }

    public function restpassword($token){
        return view('auth/new-password', ['token' => $token]);
    }

    public function updatePassword(){
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');
        if ($password !== $confirm_password) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }
        $resetModel = new RestPassword();
        $resetData  = $resetModel->where('token', $token)->first();
        if (!$resetData) {
            return redirect()->to('/forgot-password')->with('error', 'Invalid or expired token');
        }
        $userModel = new UserModel();
        $userModel->where('email', $resetData['email'])
        ->set(['password' => password_hash($password, PASSWORD_DEFAULT)])
        ->update();
        $resetModel->where('token', $token)->delete();
        return redirect()->to('/')->with('success', 'Password reset successful');
    }

}
