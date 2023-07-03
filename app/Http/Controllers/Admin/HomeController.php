<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactRequest;
use App\Models\EmailAccount;
use App\Models\Job;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::count();
        $jobs = Job::count();
        $services = Service::count();
        $contactRequest = ContactRequest::count();
        $emailAccounts = EmailAccount::count();
        $skills = Skill::count();
        $testimonials = Testimonial::count();
        $postCategories = PostCategory::count();
        $serviceCategories = ServiceCategory::count();
        $tags = Tag::count();

        return view('admin.index', compact('posts', 'jobs', 'services', 'contactRequest', 'emailAccounts', 'skills', 'testimonials', 'postCategories', 'serviceCategories', 'tags'));
    }
}
