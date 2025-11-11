<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Domains;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\NotificationEmail;
use App\Models\Action;

class AdminController extends Controller
{
  public function index(Request $request)
  {
    $adminId              = Session::get('admin_id');
    $adminName            = Session::get('admin_name');
    $adminEmail           = Session::get('admin_email');
    $total_domains        = Domains::count();
    $today                = Carbon::today();
    $thresholdDate        = $today->copy()->addDays(15);
    $totalexpiringDomains = Domains::whereBetween('expiration_date', [$today, $thresholdDate])->count();
    $adminName            = Session::get('admin_name');
    $notification_emails  = count(NotificationEmail::all());
    return view("pages.dashboard", compact("adminName", "adminEmail", "total_domains", "totalexpiringDomains", "adminName","notification_emails"));
  }

  public function domains_create()
  {
    return view("pages.create_domain");
  }

  public function domains_store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'expiration_date' => 'required|date',
    ]);
    $name = $request->input('name');
    $type = $request->input('type');
    $query = Domains::where('name', $name);
    if (is_null($type)) {
      $query->whereNull('type');
    } else {
      $query->where('type', $type);
    }
    $exists = $query->exists();
    if ($exists) {
      return redirect()->back()
        ->withErrors(['name' => 'A domain with the same name and type already exists.'])
        ->withInput();
    }
    $data = [
      'name' => $name,
      'type' => $type,
      'url' => $request->input('url') ?? null,
      'expiration_date' => $request->input('expiration_date'),
      'company' => $request->input('company') ?? 'Hostinger',
      'admin_id' => Session::get('admin_id'),
    ];
    Domains::create($data);
    return redirect()->route('domains.create')
      ->with('success', 'Domain/Hosting added successfully!');
  }

  public function domains_scan()
  {
    $today = Carbon::today();
    $thresholdDate = $today->copy()->addDays(value: 15);
    $expiringDomains = Domains::whereBetween('expiration_date', [$today, $thresholdDate])
      ->orderBy('expiration_date', 'asc')
      ->paginate(10);
    return view('pages.domains_scan', compact('expiringDomains'));
  }

  public function all_domains(Request $request)
  {
    $domains = Domains::orderBY('name','asc')->get();
    return view('pages.all_domains', compact('domains'));
  }
  public function updateDate(Request $request, $id)
  {
    dd($id);
    $request->validate([
      'expiration_date' => 'required|date',
    ]);

    $domain = Domains::findOrFail($id);
    $domain->expiration_date = $request->expiration_date;
    $domain->save();
    return redirect()->back()->with('success', 'Expiration date updated.');
  }

  public function sendMail()
  {
    $today = Carbon::today();
    $thresholdDate = $today->copy()->addDays(15);
    $expiringDomains = Domains::whereBetween('expiration_date', [$today, $thresholdDate])
      ->get();
    //$regemail = Admin::value('expiration_emails');


    // $regemail = NotificationEmail::value('email');
    
    // if ($regemail) {
    //   $emailList = array_map('trim', explode(',', $regemail));
    //   Mail::send('mail_pages.expiring_domains', compact('expiringDomains'), function ($message) use ($emailList) {
    //     $message->to($emailList)
    //       ->subject('Domains Expiring Soon');
    //   });
    //   return redirect()->back()->with('success', 'Mail sent successfully');
    // } else {
    //   $adminEmail = Session::get('admin_email');
    //   Mail::send('mail_pages.expiring_domains', compact('expiringDomains'), function ($message) use ($adminEmail) {
    //     $message->to($adminEmail)
    //       ->subject('Domains Expiring Soon');
    //   });
    //   return redirect()->back()->with('success', 'Mail sent successfully');
    // }

    $emails = NotificationEmail::pluck('email')->toArray();

if (!empty($emails)) {
    // Flatten comma-separated values if any row contains multiple emails
    $emailList = [];
    foreach ($emails as $emailString) {
        $emailArray = array_map('trim', explode(',', $emailString));
        $emailList = array_merge($emailList, $emailArray);
    }

    Mail::send('mail_pages.expiring_domains', compact('expiringDomains'), function ($message) use ($emailList) {
        $message->to($emailList)
                ->subject('Domains Expiring Soon');
    });

    return redirect()->back()->with('success', 'Mail sent successfully');
} else {
    $adminEmail = Session::get('admin_email');
    Mail::send('mail_pages.expiring_domains', compact('expiringDomains'), function ($message) use ($adminEmail) {
        $message->to($adminEmail)
                ->subject('Domains Expiring Soon');
    });

    return redirect()->back()->with('success', 'Mail sent successfully');
}

  }

  public function setting()
  {
    $notification_emails = NotificationEmail::all();
    $action              = Action::first();
    return view('pages.setting', compact('notification_emails','action'));
  }

  //toggle function for automated email
    public function toggleAutoEmail(Request $request)
  {
      $validated = $request->validate([
          'automated_email' => 'required|boolean',
      ]);

      $action = Action::first(); // or your model instance
      $action->automated_email = $validated['automated_email'];
      $action->save();

      return response()->json(['success' => true]);
  }

  public function notification_emails(){
    $domains = NotificationEmail::all();
    return view('pages.notification_emails',compact('domains'));
  }

  public function notification_emails_destroy($id){
    $del = NotificationEmail::find($id);
    $del->delete();
    if ($del) {
      return redirect()->back()->with('success', 'Notification Email Deleted Successfully!');
    } else {
      return redirect()->back()->with('error', 'Not deleted please try again');
    }
  }

  public function expiration_emails_update(Request $request){
    
    $emails   = $request->expiration_emails;
    $explodes = array_map('trim', explode(',', $emails));

    foreach($explodes as $explode){

      if(!empty($explode)){
        $exists = NotificationEmail::where('email',$explode)->exists();
        if(!$exists){
          $save        = new NotificationEmail();
          $save->email = $explode;
          $save->save();
        }
         
      }else{
        return redirect()->back()->with('error','Please Enter Notifications Emails');
      }
      
    }
    return redirect()->back()->with('success','Notifications Email Updated Successfully');
  }

  public function domain_destroy($id)
  {
    $domain = Domains::find($id);
    $delete = $domain->delete();
    if ($delete) {
      return redirect()->back()->with('success', 'Domain deleted successfully');
    } else {
      return redirect()->back()->with('error', 'Not deleted please try again');
    }
  }

}
