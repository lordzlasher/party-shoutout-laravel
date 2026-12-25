<?php
namespace App\Http\Controllers;
use App\Models\Message; use App\Models\Setting; use App\Models\VisitorLimit;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Illuminate\Support\Facades\Hash; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Str; use Illuminate\Validation\ValidationException;
class PartyController extends Controller {
    private const DEFAULTS=['backgroundColor'=>'#00ff00','textColor'=>'#ffffff','fontFamily'=>'Arial','messageFontSize'=>100,'nameFontSize'=>42,'textCase'=>'none','shadow'=>['enabled'=>true,'blur'=>10,'opacity'=>50,'distance'=>3,'angle'=>135]];
    private function setting(string $key,$default=null){$row=Setting::where('key',$key)->first(); if(!$row)return $default; $decoded=json_decode($row->value,true); return json_last_error()===JSON_ERROR_NONE?$decoded:$row->value;}
    private function putSetting(string $key,$value):void{Setting::updateOrCreate(['key'=>$key],['value'=>json_encode($value)]);}
    public function home(){return response()->view('public.index')->cookie('party_visitor',request()->cookie('party_visitor') ?: Str::random(64),60*24*365,null,null,request()->isSecure(),true,false,'Lax');}
    public function admin(){return view('admin.dashboard');}
    public function display(){return view('display.index');}
    public function login(Request $r){$data=$r->validate(['username'=>'required|string','password'=>'required|string']); if(!Auth::attempt($data,$r->boolean('remember'))){if($r->expectsJson())return response()->json(['message'=>'Username atau password salah.'],422);return back()->withErrors(['username'=>'Username atau password salah.'])->onlyInput('username');} $r->session()->regenerate(); return redirect('/admin');}
    public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/admin');}
    public function submit(Request $r){$data=$r->validate(['name'=>'required|string|max:100','message'=>'required|string|max:5000']);
      if(!Auth::check()){
        $token=$r->cookie('party_visitor'); if(!$token){$token=Str::random(64);}
        $hash=hash('sha256',$token); $cooldown=max(0,(int)$this->setting('cooldown_minutes',10));
        if($cooldown>0){
          $remaining=DB::transaction(function()use($hash,$cooldown){
                        $inserted=VisitorLimit::insertOrIgnore(['browser_token_hash'=>$hash,'last_submitted_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
            if($inserted===1) return 0;
            $row=VisitorLimit::where('browser_token_hash',$hash)->lockForUpdate()->firstOrFail();
            $allowedAt=$row->last_submitted_at->copy()->addMinutes($cooldown);
            if($row->last_submitted_at->gt(now()->subMinutes($cooldown))) return max(1,$allowedAt->getTimestamp()-now()->getTimestamp());
            $row->last_submitted_at=now();$row->save();return 0;
          });
          if($remaining>0){$mins=intdiv($remaining,60);$secs=$remaining%60;return response()->json(['error'=>'Kamu sudah mengirim pesan. Coba lagi dalam '.($mins>0?$mins.' menit ':'').$secs.' detik.','retry_after'=>$remaining],429)->cookie('party_visitor',$token,525600,null,null,$r->isSecure(),true,false,'Lax');}
        }
        $message=Message::create(['name'=>$data['name'],'message'=>$data['message']]);
        return response()->json(['success'=>true,'id'=>$message->id])->cookie('party_visitor',$token,525600,null,null,$r->isSecure(),true,false,'Lax');
      }
      $message=Message::create(['name'=>$data['name'],'message'=>$data['message']]); return response()->json(['success'=>true,'id'=>$message->id,'admin'=>true],201);
    }
    public function messages(){return response()->json(['messages'=>Message::latest()->get()->map(fn($m)=>$this->formatMessage($m))])->header('Cache-Control','no-store');}
    private function formatMessage(Message $m){return ['id'=>(string)$m->id,'name'=>$m->name,'message'=>$m->message,'createdAt'=>$m->created_at?->toISOString(),'displayed'=>$m->displayed,'displayedAt'=>$m->displayed_at?->toISOString()];}
    public function updateMessage(Request $r,Message $message){$data=$r->validate(['name'=>'required|string|max:100','message'=>'required|string|max:5000']);$message->update($data);return response()->json(['success'=>true]);}
    public function deleteMessage(Message $message){if((string)$this->setting('active_message_id','')===(string)$message->id)$this->putSetting('active_message_id',null);$message->delete();return response()->json(['success'=>true]);}
    public function displayMessage(Request $r){$data=$r->validate(['id'=>'required|integer|exists:messages,id']);$m=Message::findOrFail($data['id']);$m->update(['displayed'=>true,'displayed_at'=>now()]);$this->putSetting('active_message_id',$m->id);return response()->json(['success'=>true]);}
    public function clearDisplay(){ $this->putSetting('active_message_id',null);return response()->json(['success'=>true]); }
    public function clearAll(){Message::query()->delete();$this->putSetting('active_message_id',null);return response()->json(['success'=>true]);}
    public function displayData(){ $id=$this->setting('active_message_id');$m=$id?Message::find($id):null;$s=$this->setting('display_settings',self::DEFAULTS);return response()->json(['message'=>$m?$this->formatMessage($m):null,'settings'=>array_replace_recursive(self::DEFAULTS,is_array($s)?$s:[])])->header('Cache-Control','no-store'); }
    public function updateDisplaySettings(Request $r){$s=$r->all();$fonts=['Arial','Anton','Bebas Neue','Montserrat','Oswald','Poppins'];$r->validate(['backgroundColor'=>['required','regex:/^#[0-9a-fA-F]{6}$/'],'textColor'=>['required','regex:/^#[0-9a-fA-F]{6}$/'],'fontFamily'=>'required|in:'.implode(',',$fonts),'messageFontSize'=>'required|integer|min:32|max:180','nameFontSize'=>'required|integer|min:18|max:90','textCase'=>'required|in:none,uppercase,lowercase,capitalize','shadow'=>'required|array','shadow.enabled'=>'required|boolean','shadow.blur'=>'required|numeric|min:0|max:40','shadow.opacity'=>'required|numeric|min:0|max:100','shadow.distance'=>'required|numeric|min:0|max:20','shadow.angle'=>'required|numeric|min:0|max:360']);$clean=['backgroundColor'=>$s['backgroundColor'],'textColor'=>$s['textColor'],'fontFamily'=>$s['fontFamily'],'messageFontSize'=>(int)$s['messageFontSize'],'nameFontSize'=>(int)$s['nameFontSize'],'textCase'=>$s['textCase'],'shadow'=>['enabled'=>(bool)$s['shadow']['enabled'],'blur'=>(int)$s['shadow']['blur'],'opacity'=>(int)$s['shadow']['opacity'],'distance'=>(int)$s['shadow']['distance'],'angle'=>(int)$s['shadow']['angle']]];$this->putSetting('display_settings',$clean);return response()->json(['success'=>true,'settings'=>$clean]);}
    public function cooldown(){return response()->json(['minutes'=>(int)$this->setting('cooldown_minutes',10)]);}
    public function updateCooldown(Request $r){$r->validate(['minutes'=>'required|integer|min:0|max:10080']);$this->putSetting('cooldown_minutes',(int)$r->minutes);return response()->json(['success'=>true,'minutes'=>(int)$r->minutes]);}
}
