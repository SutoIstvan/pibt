<?php

use App\Services\DimopPricing;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

if (request()->is('dimop','dimop-plusz-eszkozbeszerzes','dimop-plusz-eszkozbeszerzes/*','dimop-jelentkezes-gyorsitasa')) config(['app.debug'=>false]);
$live=base_path()==='/home/hostinger/web/pikft.hu/public_html';
$catalog = static function () {
    $rows=json_decode(file_get_contents(config('dimop.private').'/products.json'),true,512,JSON_THROW_ON_ERROR);
    foreach ($rows as &$p) {
        $p['net']=DimopPricing::net($p['source'],$p['limit']);
        unset($p['source']);
    }
    return $rows;
};
$base='/dimop-plusz-eszkozbeszerzes';
$pages=[
    ''=>['','DIMOP Plusz 1.2.6 – Eszközbeszerzés és árajánlat','DIMOP Plusz eszközbeszerzés vállalkozásoknak','Válassz laptopot, asztali számítógépet, monitort vagy hálózati eszközt. Ellenőrizd a keretet, és kérj tételes ajánlatot minősített beszállítótól.'],
    'laptop'=>['Laptop','DIMOP Plusz laptopok és notebookok','Üzleti laptopok DIMOP Plusz eszközbeszerzéshez','Hasonlítsd össze az üzleti notebookokat memória, processzor és kijelző alapján. Nézd meg a bruttó ráfizetést, majd kérj ajánlatot.'],
    'asztali-szamitogep'=>['Számítógép','DIMOP Plusz asztali számítógépek','Asztali számítógépek DIMOP Plusz pályázathoz','Keress irodai PC-t a szükséges memória, tárhely és processzor alapján. Állítsd össze a munkaállomásokat, és kérj tételes árajánlatot.'],
    'monitor'=>['Monitor','DIMOP Plusz monitorok irodai munkához','Monitorok DIMOP Plusz eszközbeszerzéshez','Válassz irodai monitort képátló, felbontás és paneltípus alapján. Ellenőrizd a nettó árat és a bruttó keretkülönbséget ajánlatkérés előtt.'],
    'mobiltelefon'=>['Mobiltelefon','DIMOP Plusz mobiltelefonok','Céges mobiltelefonok DIMOP Plusz pályázathoz','Hasonlítsd össze az okostelefonok kijelzőjét, memóriáját és tárhelyét. Tervezd meg a céges telefonbeszerzést, és kérj ajánlatot.'],
    'tablet'=>['Tablet','DIMOP Plusz tabletek és táblagépek','Tabletek DIMOP Plusz eszközbeszerzéshez','Válassz táblagépet helyszíni adatfelvételhez vagy ügyfélbemutatóhoz. Nézd meg a memória és a tárhely méretét, majd kérj céges ajánlatot.'],
    'nas'=>['NAS','DIMOP Plusz NAS hálózati adattárolás','NAS hálózati adattároló DIMOP Plusz pályázathoz','Tervezz közös fájltárolást az irodában. Ellenőrizd a NAS lemezhelyeit, a meghajtók kapacitását és az árat, majd kérj ajánlatot.'],
    'router'=>['Router','DIMOP Plusz routerek céges hálózathoz','Üzleti routerek DIMOP Plusz eszközbeszerzéshez','Vesd össze a routerek WAN és LAN csatlakozóit az irodai hálózat sebességével. Ellenőrizd a keretet, és kérj ajánlatot.'],
    'nyomtato'=>['Nyomtató','DIMOP Plusz irodai nyomtató','Irodai nyomtató DIMOP Plusz pályázathoz','Nézd meg a színes lézernyomtató felbontását, kétoldalas nyomtatási lehetőségét és hálózati csatlakozását. Kérj tételes ajánlatot.'],
];
$show=static function (Request $request, string $slug='') use ($catalog,$live,$base,$pages) {
    abort_unless(isset($pages[$slug]),404);
    [$type,$title,$heading,$description]=$pages[$slug];
    $category=$type ?: 'Laptop';
    $products=$catalog();
    $groups=collect($products)->groupBy('type');
    $items=$groups->get($category,collect())->sortBy('net')->values();
    $canonical='https://pikft.hu'.$base.($slug?'/'.$slug:'');
    $title.=' | Paksi Informatika';
    $partner=$request->query('k');
    if ($partner!==null) $request->session()->put('dimop_partner',in_array($partner,['P001','P002','FB01'],true)?$partner:null);
    return response()->view('dimop-catalog',compact('products','live','pages','base','slug','title','heading','description','category','groups','items','canonical'))
        ->header('Cache-Control','private, no-store')->header('X-Robots-Tag',$live?'index, follow':'noindex');
};
$legacy=static function(Request $request) use ($live,$base) {
    $query=$request->server('QUERY_STRING','');
    return redirect()->away(($live?'https://pikft.hu':'https://dev.pikft.hu').$base.($query!==''?'?'.$query:''),301);
};
Route::get('/dimop-jelentkezes-gyorsitasa',$legacy);
Route::get('/dimop',$legacy);
Route::get($base,$show)->name('dimop-jelentkezes-gyorsitasa');
Route::get($base.'/{slug}',$show)->name('dimop.catalog');
Route::post('/dimop', function (Request $request) use ($catalog,$live) {
        abort_unless(DB::connection()->getDatabaseName()===($live?'hostinger_pikft_db':'hostinger_dimopdev'),503);
        $products = collect($catalog())->keyBy('sku');
        $v = $request->validate([
            'program'=>'required|in:B-26,C-26',
            'settlement'=>'required|in:net,gross',
            'company'=>'required|string|max:120',
            'tax'=>['required','regex:/^[0-9]{8}-[0-9]-[0-9]{2}$/'],
            'contact'=>'required|string|max:100',
            'email'=>'required|email:rfc|max:150',
            'phone'=>['required','regex:/^[+0-9 ()-]{7,30}$/','regex:/(?:\D*\d){7}/'],
            'project'=>'nullable|string|max:100',
            'notes'=>'nullable|string|max:1500',
            'document'=>'nullable|file|mimetypes:application/pdf|max:5120',
            'consent'=>'accepted',
            'lines'=>'required|array|min:1|max:50',
            'lines.*'=>'array:sku,qty,unit',
            'lines.*.unit'=>'required|integer|min:1',
            'lines.*.sku'=>['required','string','distinct',Rule::in($products->keys()->all())],
            'lines.*.qty'=>'required|integer|min:1|max:99',
        ]);
        $items = [];
        $net = $gross = $extra = 0;
        foreach ($v['lines'] as $line) {
            $p = $products[$line['sku']];
            $qty = (int)$line['qty'];
            $unit = $p['net'];
            if ($unit!==(int)$line['unit']) return response()->json(['error'=>'price'],409);
            $sum = $qty * (int)round($unit * 1.27);
            $items[] = ['sku'=>$p['sku'],'name'=>$p['name'],'qty'=>$qty,'unit'=>$unit,'sum'=>$sum,'limit'=>$p['limit']];
            $net += $unit * $qty;
            $gross += $sum;
            $extra += $qty * (int)round(max(0,$unit-$p['limit']) * 1.27);
        }
        $id = (string) Str::uuid();
        $contact = collect($v)->only(['company','tax','contact','email','phone','project','notes','consent'])->all();
        $dir = config('dimop.private').'/requests/'.$id;
        $pdf = Pdf::loadView('dimop-draft', compact('v','items','net','gross','extra','id'))
            ->setOption(['isRemoteEnabled'=>false,'isPhpEnabled'=>false])->setPaper('a4')->output();
        File::ensureDirectoryExists($dir,0700);
        try {
            if (File::put($dir.'/draft.pdf',$pdf)!==strlen($pdf)) throw new RuntimeException('Draft write failed');
            if ($request->hasFile('document')) $request->file('document')->move($dir,'document.pdf');
            DB::table('dimop_requests')->insert([
                'id'=>$id,'program'=>$v['program'],'settlement'=>$v['settlement'],
                'crm_state'=>$live?'queued':'sandbox',
                'partner'=>$request->session()->get('dimop_partner'),
                'contact_encrypted'=>encrypt($contact),'items'=>json_encode($items, JSON_THROW_ON_ERROR),
                'net'=>$net,'gross'=>$gross,'extra_gross'=>$extra,'has_attachment'=>$request->hasFile('document') || is_file($dir.'/document.pdf'),
                'created_at'=>now(),'updated_at'=>now()
            ]);
        } catch (Throwable $e) {
            File::deleteDirectory($dir);
            throw $e;
        }
        return response()->json(['reference'=>strtoupper(substr($id,0,8))],201);
    })->middleware('throttle:6,1')->name('dimop.request');
