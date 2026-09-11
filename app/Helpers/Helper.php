<?php

use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Facades\Agent;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use App\Models\Setting;
use App\Models\Attribute;
use App\Models\Variation;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;

if (! function_exists('check_device')) {
    function check_device($param = null){
        $device = "";
        switch ($param) {
            case 'desktop':
                $device = Agent::isDesktop();
                break;
            case 'tablet':
                $device = Agent::isTablet();
            case 'mobile':
                $device = Agent::isPhone();
                break;
            case 'os':
                $device = Agent::device();
                break;
        }
        
        return $device;
    }
}

if (! function_exists('getSizedImage')) {
    function getSizedImage($size = '',$id) {
        $size = ($size)?$size.'_':"";
        $media = DB::table('media')->where('id',$id)->first();
        if($media){
            $filename = env('APP_URL').$media->path.'/'.$size.$media->filename;
            return $filename;
        } else {
            return false;
        }
    }
}

if (! function_exists('getAttachmentUrl')) {
    function getAttachmentUrl($id) {
        $media = DB::table('media')->where('id',$id)->first();
        if($media){
            return $filename = env('APP_URL').$media->path.'/'.$media->filename;
        } else {
            return false;
        }
    }
}

if (! function_exists('thousandsCurrencyFormat')) {
    function thousandsCurrencyFormat($num) {
        if($num>1000) {
            $x = round($num);
            $x_number_format = number_format($x);
            $x_array = explode(',', $x_number_format);
            $x_parts = array('k', 'm', 'b', 't');
            $x_count_parts = count($x_array) - 1;
            $x_display = $x;
            $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
            $x_display .= $x_parts[$x_count_parts - 1];
            return $x_display;
        }
        return $num;
    }
}

if (! function_exists('get_theme_setting')) {
    function get_theme_setting($value){
        $media = Setting::where('key',$value)->first();
        return (isset($media->value))?$media->value:"null";
    }
}

if (! function_exists('getUtmCampaign')) {
    function getUtmCampaign($params = null){
        if(request()->has('utm_campaign')){
            return request()->get('utm_campaign');
        }
        return ($params)?$params:get_theme_setting('utm_campaign');
    }
}

if (! function_exists('getUtmSource')) {
    function getUtmSource($params = null){
        if(request()->has('utm_source')){
            return request()->get('utm_source');
        }
        return ($params)?$params:get_theme_setting('utm_source');
    }
}

if (! function_exists('getCommunicationMedium')) {
    function getCommunicationMedium($params = null){
        if(request()->has('lead_type')){
            return request()->get('lead_type');
        }
        return ($params)?$params:get_theme_setting('lead_type');
    }
}

if (! function_exists('getCategoryMenu')) {
    function getCategoryMenu($params = null){
        $categories = DB::table('categories')->where('id','!=' , "5")->get();
        return $categories;
    }
}

if (! function_exists('getCategories')) {
    function getCategories($params = null){
        $categories = Category::where('status',"1")->get();
        return $categories;
    }
}

if (! function_exists('getServices')) {
    function getServices($category_id = null,$ids = null){
        $services = DB::table('services');
        if($category_id){
            $services = $services->where('category_id',$category_id);
        }
        if($ids){
            $services = $services->whereIn('id',json_decode($ids));
        }
        $services = $services->get();
        return $services;
    }
}

if (! function_exists('getServicesByVisibility')) {
    function getServicesByVisibility($category_id = null){
        $services = DB::table('services');
        if($category_id){
            $services = $services->where('category_id',$category_id);
        }
        $services = $services->where('featured_visibility',"1")->get();
        return $services;
    }
}

if (! function_exists('products')) {
    function products($category_id = null,$brand_id = null,$limit=20){
        $products = Product::where('status', '1')->with([
            'item.brand',
            'variants' => function ($query) {
                $query->where('status', '1');
            }
        ]);
        if ($category_id) {
            $products = $products->whereHas('item', function ($query) use ($category_id) {
                $query->where('category_id', $category_id);
            });
        }
        if ($brand_id) {
            $products = $products->whereHas('item', function ($query) use ($brand_id) {
                $query->where('brand_id', $brand_id);
            });
        }
        $products = $products->paginate($limit);
        return $products;
    }
}

if (! function_exists('getProduct')) {
    function getProduct($key, $value) {
       return $product = Product::where($key,$value)->first();
    }
}
if (! function_exists('getAttributes')) {
    function getAttributes(){
        $attributes = Attribute::all();
        return $attributes;
    }
}
if (! function_exists('getVariationsByConfigId')) {
    function getVariationsByConfigId($config_id = null){
        $variations = Variation::where('attribute_id',$config_id)->get();
        return $variations;
    }
}

if (! function_exists('getVariationsByAttributeId')) {
    function getVariationsByAttributeId($attribute_id = null){
        $variations = Variation::where('attribute_id',$attribute_id)->get();
        return $variations;
    }
}

if(!function_exists('getBrands')) {
    function getBrands($category_id = null,$limit=10){
        $brand = Brand::where('status', '1');
        if($category_id){
            $brand = $brand->where(function($query) use ($category_id) {
                $query->where('category_id', $category_id)
                      ->orWhereJsonContains('category_id', (string) $category_id)
                      ->orWhereJsonContains('category_id', (int) $category_id)
                      ->orWhere('category_id', 'like', '%"' . $category_id . '"%');
            });
        }
        return $brand->limit($limit)->orderBy('name','asc')->get();
    }
}

if (! function_exists('getFaqs')) {
    function getFaqs(){
        $faqs = DB::table('faqs')->where('status',"1")->get();
        return $faqs;
    }
}

if (! function_exists('getFaqsById')) {
    function getFaqsById($faqs){
        $faqs = DB::table('faqs')->whereIn('id',json_decode($faqs))->where('status',"1")->get();
        return $faqs;
    }
}

if (! function_exists('getTestimonials')) {
    function getTestimonials($params = null){
        $testimonials = DB::table('testimonials')
        ->join('clients', 'clients.id', '=', 'testimonials.client_id')
        ->select('testimonials.*', 'clients.name as client_name','clients.company_name as company','clients.designation','clients.featured_image as client_image')
        ->where('testimonials.status',"1")
        ->distinct()
        ->get();
        return $testimonials;
    }
}

if (! function_exists('randomString')) {
    function randomString($length = 16) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('menu')) {
    function menu($machine_name, $view = 'components.menu')
    {
        $menu = \App\Models\Menu::with(['parent_items.children' => function($query) {
            $query->where('status', 1);
        }])
        ->where('machine_name', $machine_name)
        ->where('status', 1)
        ->first();

        if (!$menu) {
            return '';
        }

        return view($view, ['items' => $menu->parent_items->where('status', 1)])->render();
    }
}