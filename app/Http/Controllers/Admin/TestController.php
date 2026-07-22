<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
require_once app_path('Helpers/HasPermission.php');
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use DB;

class TestController extends Controller
{
    public function index()
    {
        $emails = ['abhyudayaslatttpoint@gmail.com',
            'sukisukirtisangar123@gmail.com',
            'malina@blueboxtalents.com',
            'shreyas.manager@riseworldwie.in',
            'divaa.business002@gmail.com',
            'ashwanii.___.singh77640@gmail.com',
            'payal@famebitmedia.com',
            'shreukadam1812@gmail.com',
            'ncagaichuvaigal@gmail.com',
            'promovenkat@gmal.com',
            'tewandish123@gmail.com',
            'ugc.shrishti@gmail.com',
            'aditisinghhits@gmail.com',
            'businesstechpradeep@gmail.com',
            'radhaa18699@gmail.com',
            'aaru.dan@circuitmgmt.com',
            'xyaa@revenntesports.com',
            'workwithsiwet@gmail.com',
            'business@thehello.com',
            'shindekalpesh664@gmail.com',
            'Mehergussain17@gmail.com',
            'rairaikaustubh92@gmail.com',
            'varnikavarnika.khurana373@gmail.com',
            'simratkaur8008@gmial.com',
            'pavan91607@gmail.com',
            'shashakshamkamboj05@gmail.com',
            'sincereleyaditii@gmail.com',
            'ankitaankitanathanki2001@gmail.com',
            'Manjotsingh4598@gmail.com',
            'tsmeghna003@gmail.com',
            'givindmittal114081997@gmail.com',
            'malhar.kalame@clout.pocketes.in',
            'nandinisharma5086@gmail.com',
            'diksha.sachdev@clout.pocketace.in',
            'anitasdigitaldiaryy@gmail.com',
            'tyagtyagisonali8211@gmail.com',
            'vedhvaani@gmail.com',
            'collabwithritvik@gmail.com',
            'ishita.khanna@hotmail.com',
            'viraloveoffical@gmail.com',
            'business.mridulsharmaa@gmail.com',
            'business.jhanviibhatiaa@gmail.com',
            'chhaviahlawatt2@gmail.com',
            'kaifmemeonop@gmail.com',
            'anishkapathakk1@gmail.com',
            'imzohhaib.khann@gmail.com',
            'riyasinghbharwal@gmail.com',
            'kumakumavatprathmesh041@gmail.com',
            'collab@therebelkid.in',
            'honeysznn@cloud.com',
            'shubhi.joshi4contactshubhijoshiii@gmail.com',
            'poojajoshibc@gmail.com',
            'jojoshrutifotcollab@gmail.com',
            'collab@unnatimalharkar.com',
            'taniya.work2410@gmail.com',
            'thelutimatetrader198@gmail.com',
            'sorab@plugmedia.in',
            'that.review.addict@x.cloutflow.com',
            'support@dermand.in',
            'funnymaniiiii15@gmail.com',
            'shivaanii.bharadwaj@gmail.com',
            'nishanishajagwanii@gmail.com',
            'poojaakakodhar@gmail.com',
            'rithika.offical03@gmail.com',
            'business@tradingwithsidhan.com',
            'rititk@tradewinacademy.com',
            'collabwithrakshanda@gmail.com',
            'crew.youngflimistaan@gmail.com',
            'contactsimarankhannn@gmail.com',
            'moonsoondey.business@gmail.com',
            'sbijalthakor7878@gmail.com',
            'potatomarketingin@gmail.com',
            'uttej@wincityre.com',
            'meshanaya302@gmail.com',
            'kinjalgupta1808@gmail.com',
            'skavita0101@gmail.com',
            'Nishthachugh25@outlook.com',
            'contact@shardakitchen.com',
            'nehadeepakshah@wearelit.com',
            'shubhra.vaity@cloutpocketaces.in',
            'eternyayaurveda@gmail.com',
            'yogyatrawithsashi@gmail.com',
            'namaste@shaniyoga.in',
            'drdrnehashandilya@gmail.com',
            'gaikwagaikwadsaloni6@gmail.com',
            'tanushreepunshi@gmail.com',
            'vinisameriya09@gmail.com',
            'roshnichakroborty50@gmail.com',
            'ishikaaraova@gmail.com',
            'samkitddongmu@gmail.com',
            'yashjethmalani1@gmail.com',
            'sanjaysanjaydangi931@gmail.com',
            'rahulrocketsethi2002@gmail.com',
            'nileshroy648@gmail.com',
            'collabwithnayva@gmail.com',
            'kashyapdvya0406@gmail.com',
            'shreshrejain22@gmail.com',
            'ashi.lfot@gmail.com',
            'vaibhavidwivedi020@gmail.com',
            'sungjemlila@cree8a.com',
            'blishkins@gmail.com',
            'officialnidhi26@gmail.com',
            'gunjanseh11@gmail.com',
            'padhupadmavathivlogs@gmail.com',
            'chetnapandecollaborations@gmail.com',
            'ananya@interiormaata.com',
            'bhardwajjeetu100@gmail.com',
            'delhifoodgirl@gmail.com',
            'sobit.tamang21@gmail.com',
            'arij_chou@hotmail.com',
            'niharikajain@hotmail.com',
            'mallufoodstories@gmail.com',
            'info.somyarajputofficial@gmail.com',
            'pranavspinsta@gmail.com',
            'foodholicmumbai@gmail.com',
            'Jokerkihaveli@8bitcreatives.in',
            'mrugau@gmail.com',
            'subhrajitnandi44@gmail.com',
            'kinjalbhanushali918@gmail.com',
            'akrutiviras@gmail.com',
            'himadripatel02@gmail.com',
            'avinashsachdev.86@gmail.com',
            'shraddhadangar27@gmail.com',
            'poojagor@wearelit.co',
            'snehakhancollab@gmail.com',
            'komalsingh2812@gmail.com',
            ];

            foreach($emails as $email){
                $users = DB::table('user_acitvities')
                    ->join('users', 'users.id', '=', 'user_acitvities.user_id')
                    ->select('users.name', 'users.email', 'user_acitvities.content', 'user_acitvities.title')
                    ->where('content','LIKE',"%$email%")
                    ->first();
                    
                    // echo $users->name.' => '.$users->email.' => '.$users->title.' => '.$users->content;
                    // print_r($email);
                    echo '<pre>';
                    print_r('<h1>'.$email.'</h1>');
                    print_r('<br>');
                    if(isset($users->name)){
                        print_r('<b>'.$users->name.'</b>');
                        print_r('<br>');
                        print_r($users->email);
                        print_r('<br>');
                        print_r($users->title);
                        print_r('<br>');
                        print_r(json_decode($users->content));
                    }
                    print_r('<br><br><br>');
                    // exit;

            }
    }


    public function testing()
    {

        $emails = [
'msanchit36@gmail.com',
'gulwanibhawna@gmail.com',
'nikhilpatel286.np@gmail.com',
'muasonalporwal@gmail.com',
'aashie.glamchica@gmail.com',
'dhamija252@gmail.com',
'bhallasujata112@gmail.com',
'sc2851789@gmail.com',
'kimayamasurkar8@gmail.com',
'ritanjalitoppo11@gmail.com',
'humakhancreativeline@gmail.com',
'jnehul27@gmail.com',
'akshay.rpt.rt@gmail.com',
'priyaagarwal79848@gmail.com',
'preetkaurjethra@icloud.com',
'pavithraaviyer@gmail.com',
'nmalik9537@gmail.com',
'laxmi.soni@icloud.com',
'tulipsehgal@icloud.com',
'abhishekvaghela9718@gmail.com',
'nanchie.flower@gmail.com',
'benganidivya@gmail.com',
'coolest.dsinghal97@gmail.com',
'collab.leena@gmail.com',
'chiragsajnani20@gmail.com',
'shripadmarathe7@gmail.com',
'riddhijariwala18@gmail.com',
'mmakeupmind@gmail.com',
'bookingsamaanfaridy@gmail.com',
'ankitaabhowmik97@gmail.com',
'srishtiarora997@gmail.com',
'ishikasahni73@gmail.com',
'nitika.gusain1827@gmail.com',
'vinikharbanda@gmail.com',
'dikshagoyal2910@gmail.com',
'urvashigupta0007@gmail.com',
'prakarti.dev@unacademy.com',
'collab.samiksha@gmail.com',
'triparnab993@gmail.com',
'anjali.c08@gmail.com',
'ruchiramookerjee96@gmail.com',
'haseeb.touqueer@gmail.com',
'nawabibanarsi@gmail.com',
'ranideepaofficial@gmail.com',
'twinverma1@gmail.com',
'ankssofficial@gmail.com',
'nousheenbegum1305@gmail.com',
'singhshivraj.8291@gmail.com',
'anishaj004@gmail.com',
'anuragshukla1844@gmail.com',
'itsrubyworld@gmail.com',
'sumitpant1098@gmail.com',
'ashy1shetty@gmail.com',
'singh.komall2021@gmail.com',
'harshita5996@gmail.com',
'abhishekgarad5677@gmail.com',
'puravnagi2@gmail.com',
'rudrasrocxx@gmail.com',
'cindydsilva@ymail.com',
'akriti.ejain22@gmail.com',
'trishacoelho.tc@gmail.com',
'sejalchiragjain@gmail.com',
'sonamtiwari2807@gmail.com',
'iamsnisha@gmail.com',
'harshitadave06@gmail.com',
'shayani.boliar1@gmail.com',
'muskanahmed15dec@gmail.com',
'ashrafgaddi078@gmail.com',
'oshytyagi2@gmail.com',
'nehawork1810@gmail.com',
'drmariyavhora@gmail.com',
'anishkay22@gmail.com',
'barkha.giria@gmail.com',
'goya.priya456@gmail.com',
'keywodrankers@gmail.com',
'beautifulangelmoody@gmail.com',
'ishahakkim11@gmail.com',
'khusboojain03@gmail.com',
'preetiprajapati90@gmail.com',
'priyanshitolia5135@gmail.com',
'foodmylifeline@gmail.com',
'karanpandit805@gmail.com',
'zalimaa25@gmail.com',
'facestoriesbymkay@gmail.com',
'ma5066770@gmail.com',
'yaaaaasssfood@gmail.com',
'pratikshasharma0192@gmail.com',
'sonika0908@gmail.com',
'sadiya_shariff2003@yahoo.com',
'barikswatishree5@gmail.com',
'the.indian.messieurs@gmail.com',
'9t6c62w5w7@privaterelay.appleid.com',
'monika22work@gmail.com',
'the.study.aesthetics00@gmail.com',
'harshitasharma2793@gmail.com',
'mohitchaudhary2772001@gmail.com',
'mantisen736@gmail.com',
'ishan0828.is@gmail.com',
'drashti911@gmail.com',
'somyasinghrathore@gmail.com',
'sanjayofficial@outlook.in',
'moondasgupta885@gmail.com',
'sanchitsaran1997@gmail.com',
'themagicplatter@gmail.com',
'kkworks1408@gmail.com',
'pradeep.preeti149@gmail.com',
'wafakrahman@gmail.com',
'angelelie6@gmail.com',
'manoharpuri1997@gmail.com',
'khansaqlain1010@gmail.com',
'upsidesunny13@gmail.com',
'kk.business14@gmail.com',
'baglishruti@gmail.com',
'sangriahues@gmail.com',
'nustafoodie101@gmail.com',
'datbonggal@gmail.com',
'858kgq8kct@privaterelay.appleid.com',
'dasankita0411@gmail.com',
'chopmonika93@gmail.com',
'momspassion.1605@gmail.com',
'seeratmidha7@gmail.com',
'dhavandiksha98@gmail.com',
'pradyumnsingh1308@gmail.com',
'monica.agnihotri3112@gmail.com',
'ss2940.ss@gmail.com',
'seenumandar@gmail.com',
'gact498@gmail.com',
'soumi.officials@gmail.com',
'rashibhavnani89@gmail.com',
'sharmahem2000@gmail.com',
'shahana7071@gmail.com',
'twinsikhveer@gmail.com',
'tk.tanyakhanna98@gmail.com',
'param2820.mail@gmail.com',
'jeremy@fashionmostwanted.com',
'poseandbreathe@gmail.com',
'sumeshskc1122@gmail.com',
'riakriplaniwork@gmail.com',
'captainsonali@gmail.com',
'shwetasinghkirti@gmail.com',
'rajrupaleosix@gmail.com',
'jyotirai7575@gmail.com',
'navyapathania@gmail.com',
'heyimhimanshu05@gmail.com',
'r6nmzjhs7j@privaterelay.appleid.com',
'chaurasia.diksha543@gmail.com',
'ugcbyvidhya@gmail.com',
'komal.saboo.ks@gmail.com',
'shireenjamil965@gmail.com',
'lodhpuspita1@gmail.com',
'sourabhkahar67@gmail.com',
'shilpa.bindlish@gmail.com',
'avneetkaur92.ak@gmail.com',
'yuvijadeja73@gmail.com',
'adnanusmani175@gmail.com',
'akanksha.sharma716@gmail.com',
'divya0010@gmail.com',
'vlogwithnehuofficial@gmail.com',
'zy82mnz7cz@privaterelay.appleid.com',
'smeyank@gmail.com',
'hersheyyy444@gmail.com',
'garimavavtar@gmail.com',
'alishalakra3758@gmail.com',
'vishjagtap22@gmail.com',
'gaurika.pandey03@gmail.com',
'nmantri@outlook.com',
'radhika96goyal@gmail.com',
'bonniesarkar504@gmail.com',
'ik1792003@gmail.com',
'kolkataradda2020@gmail.com',
'evamaudemua@gmail.com',
'prajapatideep63@gmail.com',
'itspriyanka.bain97@gmail.com',
'kukkumoulisha@gmail.com',
'shiprajain726@gmail.com',
'sanamsam1996@gmail.com',
'ugcwithkripa@gmail.com',
'piyamishra160@gmail.com',
'foodieejodi@gmail.com',
'elukhoja7943@gmail.com',
'pearlmenezes17@gmail.com',
'ashiyadhn14@gmail.com',
'tarandeep912@gmail.com',
'krumbbeasst@gmail.com',
'toshisoni481@gmail.com',
'arij_chou@hotmail.com',
'hafizachhipa@gmail.com',
'anjalijangjd1199@gmail.com',
'hrithikudani1818@gmail.com',
'sonispeaker@gmail.com',
'hkmurali@gmail.com',
'mansiroy833@gmail.com',
'rd002983@gmail.com',
'tvishwakarma105@gmail.com',
'sukanyakalinga@gmail.com',
'chaurasia.vivek9@gmail.com',
'soundarya0705@gmail.com',
'findsandfavescorner@gmail.com',
'bhavishyasharma0202@gmail.com',
'nikki.me966@gmail.com',
'subhechharoy44@gmail.com',
'divyeshbhatt421@gmail.com',
'rushi.acharya@icloud.com',
'smrutiprabhalenka@gmail.com',
'thestylewhile@gmail.com',
'akankshak393@gmail.com',
'adityapawar262003@gmail.com',
'gurpreet004822@gmail.com',
'anuradhamohinta16@gmail.com',
'aggarwalpoonam1990@gmail.com',
'arpit.imp@gmail.com',
'pavnisharma997@gmail.com',
'managekta@gmail.com',
'tubamullaji17@gmail.com',
'aryaa.arora@gmail.com',
'pinkpetals2019@gmail.com',
'smitaranipanda2017@gmail.com',
'jezkhan001@gmail.com',
'vihangimjoshipura@gmail.com',
'ariayadav789@gmail.com',
'vanika.10goel@gmail.com',
'debiduttamohanty80@gmail.com',
'foodinspira4@gmail.com',
'pr898199@gmail.com',
'meghasaha1129@gmail.com',
'officialnandini1997@gmail.com',
'nishthasalwan1412@gmail.com',
'sahilapearl@icloud.com',
'yuvarajjadhav10@gmail.com',
'q8c94n6v6k@privaterelay.appleid.com',
'savitasaraswat123@gmail.com',
'manyarana97@gmail.com',
'nancyprincess88@gmail.com',
'namratagracy.11@gmail.com',
'fatizohra089@gmail.com',
'mahek36@gmail.com',
'coolrules_500@yahoo.co.in',
'akankshaarathi@gmail.com',
'poojasaraf47@gmail.com',
'ayadav73887@gmail.com',
'chocolate.mystery11@gmail.com',
'thebeardedfoodie06@gmail.com',
'ahujapiyush716@gmail.com',
'agrahari.rupanshu@gmail.com',
'sharupatil117@gmail.com',
'akankshamaheshwari2606@gmail.com',
'bristi1616@gmail.com',
'priyanjanamns@gmail.com',
'priyankahasija98@gmail.com',
'omprakash15122003@gmail.com',
'hsf2j4zsph@privaterelay.appleid.com',
'abhishekajith75@gmail.com',
'aanchal.prettyface@gmail.com',
'arpitamallick2@gmail.com',
'daddyskitchen1978@gmail.com',
'ns3954826@gmail.com',
'ketansms2000@gmail.com',
'vbankar8@gmail.com',
'bakebychans@gmail.com',
'duttaankita196@gmail.com',
'drashtivaraiya10@gmail.com',
'sadhvikunal@gmail.com',
'elhamsiddiqua@gmail.com',
'djjay5829@gmail.com',
'roumitasingha2560@gmail.com',
'dikshasindhwani7@gmail.com',
'poojamali548@gmail.com',
'yuotube.emailing2190@gmail.com',
'ftasneem11@yahoo.in',
'dhwanibansal15@gmail.com',
'pragatisonibharti@gmail.com',
'vicky.v.yadav@gmail.com',
'deepa21kaushik@gmail.com',
'shwetajain21@yahoo.com',
'karmakarmanidipta@gmail.com',
'dubeyanahita9@gmail.com',
'jnvsachdeva@gmail.com',
'thatglimmergirl@gmail.com',
'surajs830@gmail.com',
'arjunjalal6470@gmail.com',
'basicblushh@gmail.com',
'kalwarsonali@gmail.com',
'divya.misra95@gmail.com',
'kaurlifts08@gmail.com',
'theteenagetales@gmail.com',
'mpiya350@gmail.com',
'kanishk.bairagi6266@gmail.com',
'rinklegonsalves@gmail.com',
'sejpalpari26@gmail.com',
'rinkidua12@gmail.com',
'mathsbuapoorva@gmail.com',
'suruchiofficial99@gmail.com',
'monmkhrj86@gmail.com',
'dutta_sumali@yahoo.com',
'nehafarheen9416@gmail.com',
'heelsnwheels2020@gmail.com',
'saakshi03shah@gmail.com',
'scharlzn@gmail.com',
'sumpra26@gmail.com',
'priyasjha0@gmail.com',
'educatormommy31@gmail.com',
'thatbelovedkaur@gmail.com',
'skkashif675@gmail.com',
'kalyani97@gmail.com',
'ameer.tooba@gmail.com',
'jainnisha495@gmail.com',
'mnishasingh1999@gmail.com',
'jasaniprachi04@gmail.com',
'alishaperween56@gmail.com',
'cdu9201@gmail.com',
'pinchofshiish@gmail.com',
'hello.divyabhatt@gmail.com',
'kokaterupali2009@gmail.com',
'payvatsy@gmail.com',
'purnima171995pandey@gmail.com',
'aartismehandiarts@gmail.com',
'teamgajju@gmail.com',
'coolhimanshi.agarwal@gmail.com',
'navneetkaur3196@gmail.com',
'nishagowda9901519685@gmail.com',
'redefininurself@gmail.com',
'bhartich16@gmail.com',
'grsunaina@gmail.com',
'rishikagswm@gmail.com',
'rishabhrohilla21@gmail.com',
'vrindalamba1312@gmail.com',
'balislens@gmail.com',
'shwetachaudhary0003@gmail.com',
'anvitasco@gmail.com',
'avinashkirankashyap@gmail.com',
'jhanvibhatt1@gmail.com',
'muskanparwani897@gmail.com',
'reshud59@gmail.com',
'anuvenki1436@gmail.com',
'smehere7@gmail.com',
'sakshambagri07@gmail.com',
'sumanbasu305@gmail.com',
'rahela.lashkari1324@gmail.com',
'kanchi.deepa1992@gmail.com',
'himandrisingh11@gmail.com',
'mansikhanna9@gmail.com',
'piyush.gurbhele61@gmail.com',
'shuklaje012@gmail.com',
'singharjun7571@icloud.com',
'bhavana.nayzarayhul@gmail.com',
'aish171105@gmail.com',
'info@withanisha.com',
'urbanlifesneha@gmail.com',
'jyotipriyabaskey2000@gmail.com',
'roohi.cgc@gmail.com',
'laasyakadumuri@gmail.com',
'anushree.mazumdar@outlook.com',
'poojapraansh10@gmail.com',
'pranchal.omar1@gmail.com',
'sujata.dash2001@gmail.com',
'ravinarao121293@gmail.com',
'amitdey85789@gmail.com',
'prabhatmongia@gmail.com',
'stoogequeen2728@gmail.com',
'vanshitanankani318@icloud.com',
'nasibfrotan74@gmail.com',
'businesswithitz@gmail.com',
'kauramrita86@gmail.com',
'business.ritikmahajan@gmail.com',
'dipikasarkar1333@gmail.com',
'raineetu80@gmail.com',
'marvellance.11@gmail.com',
'ksangelia7888@gmail.com',
'khushiutube2024@gmail.com',
'styledbykarina@gmail.com',
'jaseem.me@gmail.com',
'kamelia2.roy@gmail.com',
'shalu.vermanhr@gmail.com',
'rajdeepboruah7467@gmail.com',
'blushpopsy09@gmail.com',
'j9wv27dn8r@privaterelay.appleid.com',
'lipika9527roy@gmail.com',
'shivikashardaa@gmail.com',
'krishnarajput1897@gmail.com',
'ishikaagarwal0904@gmail.com',
'mhwdb8xrtd@privaterelay.appleid.com',
'thatcouplewhoexplore@gmail.com',
'misspolly1604@gmail.com',
'yogsetu.007@gmail.com',
'ishwarrazz54@gmail.com',
'sudhachahar84@gmail.com',
'r9w7rd9cc9@privaterelay.appleid.com',
'appyshah85@gmail.com',
'goyalrashmi714@gmail.com',
'tastebird.sonia@gmail.com',
'komalthapliyal021@gmail.com',
'aartirani8@gmail.com',
'patel.charmy11@gmail.com',
'ayushee.tiwarii@gmail.com',
'as90357@gmail.com',
'sewa.fly@gmail.com',
'amrin.jabin14@gmail.com',
'mail.disny@gmail.com',
'tastyhealthyyummyofficial@gmail.com',
'divya.dia1720@gmail.com',
'aasiya78600@gmail.com',
'beautystreakbyvinika@gmail.com',
'mydreamcrescent@gmail.com',
'greatglady@gmail.com',
'kurkur_kurkur1@yahoo.co.in',
'mukulsuyal2@gmail.com',
'malhotraakshay1304@gmail.com',
'megha.slg2010@gmail.com',
'fgv2fysgx7@privaterelay.appleid.com',
'bgzntv7962@privaterelay.appleid.com',
'srijanidutta21219@gmail.com',
'joicypinto11@gmail.com',
'hussainalefiyah@gmail.com',
'sakshamjaiswal199807@gmail.com',
'ragini.styletabloid@gmail.com',
'prasadnisha00@gmail.com',
'ishikamanchanda29@gmail.com',
'fameupfood@gmail.com',
'kiyashmibarman@gmail.com',
'krishna.patel21104@gmail.com',
'ganpati.deepi101@gmail.com',
'jinteebarman02@gmail.com',
'ak47mediahouse@gmail.com',
'nzspmbjxy7@privaterelay.appleid.com',
'sahilshivani7788@gmail.com',
'naqvishabeena@gmail.com',
'honeyjsheth@gmail.com',
'sakshi.kap3@gmail.com',
'sunitha006@gmail.com',
'kiarakaurr@gmail.com',
'rakshanda.singhal2@outlook.com',
'hi@aishwaryaiyengar.com',
'dr.shaktichopra@gmail.com',
'swtmshr4@gmail.com',
'chawlamanu80@gmail.com',
'geet84112arora@gmail.com',
'suryasimha10@gmail.com',
'teamsiddhee@gmail.com',
'bizwithakhil@gmail.com',
'shraddharane.work@gmail.com',
'shrutituli1@gmail.com',
'andlibjuhi29@gmail.com',
'palakjain.biz@gmail.com',
'keshavtyagi4944@gmail.com',
'chawla06.tanya@gmail.com',
'radhikatokas8@gmail.com',
'nbnikhilb@gmail.com',
'soumyanayyar05@gmail.com',
'nipanshigarg@gmail.com',
'ppatkar1004@gmail.com',
'jenyscloset@gmail.com',
'raoteriddhi@gmail.com',
'aasijaharshika1125@gmail.com',
'eshanister@gmail.com',
'chakshuj95@gmail.com',
'tanushvimehta12@gmail.com',
'bongocookk@gmail.com',
'jaspreetarora313@gmail.com',
'ainagupta156@gmail.com',
'priyanshubirla0987@gmail.com',
'sanyamrig1111@gmail.com',
'swayamshekahwat13@gmail.com',
'trisheetaatejj@gmail.com',
'mandar4400@gmail.com',
'maharashtraig2015@gmail.com',
'nabymua@gmail.com',
'jhadeepa001@gmail.com',
'vinitamahaale@hotmail.com',
'sys1262004@gmail.com',
'ravikumarkuldeep@gmail.com',
'sonamtyagii1994@gmail.com',
'rkrohankundu@gmail.com',
'karmakarrishav15161718@gmail.com',
'vinitvijaymhatre@gmail.com',
'brahmabhanti@gmail.com',
'jannatul.ferdousbismee@gmail.com',
'deepayan.bhowmick@gmail.com',
'ghoshlabony16@gmail.com',
'kshiprapandya1@gmail.com',
'talk2sanmati@gmail.com',
'gurleenzworld@icloud.com',
'gsinghal885@gmail.com',
'savimordani@gmail.com',
'av.jit.bis@gmail.com',
'irubyidris@gmail.com',
'chinmay.prabhu13@gmail.com',
'yashikamishra58@gmail.com',
'paulankit169@gmail.com',
'shikhasharma2596@gmail.com',
'yaminitutika73@gmail.com',
'akshitabatra880@gmail.com',
'drshraddhajajoo@gmail.com',
'majumdersakshi@gmail.com',
'2001aditi.ghosh@gmail.com',
'jainanisha13@gmail.con',
'stefficyrill00@gmail.com',
'samriddhiguha77@gmail.com',
'chatorichatpati@gmail.com',
'shrutidubey6760@gmail.com',
'tishasaha641@gmail.com',
'kunicacamay@gmail.com',
'socialkingassam@gmail.com',
'shreejitabhattacharya22@gmail.com',
'tharwani.preeti@gmail.com',
'bs9382268@gmail.com',
'aanchal.thapar06@gmail.com',
'oberoi.naveen@gmail.com',
'beautybeesuman@gmail.com',
'ranavidhi69@gmail.com',
'aarti.dharampuriya@gmail.com',
'geecika@gmail.com',
'thevogueandstyle@gmail.com',
'foodietrendz@gmail.com',
'kajalkonde34@gmail.com',
'work.harshithahari@gmail.com',
'afzalkhan6783736@gmail.com',
'kulsurbhi5@gmail.com',
'12khusi@gmail.com',
'somewherewithrishabh@gmail.com',
'arijitjio999@gmail.com',
'ankitasangwan128@gmail.com',
'bhavika077@gmail.com',
'legallyanuj@gmail.com',
'moitreyeeganguly6619@gmail.com',
'classifiedbirdshivali12@gmail.com',
'bansalnandini910@gmail.com',
'harsha.phoenixpro@gmail.com',
'angelonearth1983@gmail.com',
'meghaty5876@gmail.com',
'kapilsharma8826559203@gmail.com',
'shubharch098@gmail.com',
'shatarupa1997@gmail.com',
'bbipasha93@gmail.com',
'jsaurabh547@gmail.com',
'realabhistar@gmail.com',
'ritanshuchouhan06@gmail.com',
'teamshivanshu@gmail.com',
'aakritikushwaha16@gmail.com',
'diptisolanki1990@gmail.com',
'payaljain1105.pj@gmail.com',
'kanishk.cham@icloud.com',
'riaanand08@gmail.com',
'amritammy09@gmail.com',
'ishikakansal001@gmail.com',
'shreyasiroy14@gmail.com',
'deeptisahni7@gmail.com',
'joshinikita6@gmail.com',
'avniinfluencer@gmail.com',
'arjunkrnishad0017@gmail.com',
'kumarianshu989@gmail.com',
'thesinghdel1118@gmail.com',
'gunjan.kohli1996@gmail.com',
'fashionfixateofficial@gmail.com',
'aparnad3027@gmail.com',
'thefasterworld@gmail.com',
'dnamatched.2327@gmail.com',
'shubham2kool33@gmail.com',
'arbazkhan570.ak@gmail.com',
'riddhi1982@gmail.com',
'shrinisha1510@gmail.com',
'tanishamaheshwari234@gmail.com',
'jasleentwinkalnagpal@gmail.com',
'kjkunaljain123@gmail.com',
'aavanya07@gmail.com',
'bhavikaramani07@gmail.com',
'chanduupadhyay24@gmail.com',
'delhidaafood@gmail.com',
'misbahchhipa@gmail.com',
'sank2603@icloud.com',
'mahimamalviya2082@gmail.com',
'amstar1125@gmail.com',
'chakshuchaudhary18@gmail.com',
'twijain123@gmail.com',
'nikitashaambedkar@gmail.com',
'itsallaboutaish@gmail.com',
'wisteria.tara@gmail.com',
'thefoodntraveljournal@gmail.com',
'thepepperdoober@gmail.com',
'abinashdolai124@gmail.com',
'vipulroy870@gmail.com',
'sahilansari0919@gmail.com',
'emceesourabhsanghvi@gmail.com',
'richanigam.vlogs@gmail.com',
'ankurankur20m@gmail.com',
'rishika.goel6@gmail.com',
'dayita.sengupta@gmail.com',
'hanayaandmom@gmail.com',
'sushreetapalwork@gmail.com',
'hairstylevision@gmail.com',
'radhikab066@gmail.com',
'shekhsam1319@gmail.com',
'lifeofgen@gmail.com',
'bloggerasha25@gmail.com',
'cadeltales@gmail.com',
'funkyblogger@gmail.com',
'tripathisweta2387@gmail.com',
'leena.tuteja1988@gmail.com',
'letstalkbusinesswithnsr@gmail.com',
'mehar.parwani7@gmail.com',
'soniasingh318787@gmail.com',
'gargi8mjm8raichand@gmail.com',
'priyadhairya@gmail.com',
'beautybehold221197@gmail.com',
'royanupama0007@gmail.com',
'sadhviyadav28@gmail.com',
'preetwadhwani178@gmail.com',
'veenukaur82@gmail.com',
'tushky22143@gmail.com',
'jinaljoshi7.7@gmail.com',
'itzvikusworld@gmail.com',
'poojasonirahul0@gmail.com',
'nishu.guna@gmail.com',
'sayandasdd1@gmail.com',
'x8446ndcx9@privaterelay.appleid.com',
'aribazainab@gmail.com',
'rushikamodeyt@gmail.com',
'explorewithanukriti@gmail.com',
'singhritika292002@gmail.com',
'tanzeemsiddiqui64@gmail.com',
'sayani1gemini@gmail.com',
'tysonraza786920@gmail.com',
'sidhichadha@gmail.com',
'nehalnayar@gmail.com',
'bhoomivalecha20@gmail.com',
'oyefoodiesingh05@gmail.com',
'thatkaurgirl1991@gmail.com',
'harshchauahan1813@gmail.com',
'ayushi.esha27@gmail.com',
'ramanswami325@gmail.com',
'harshsrivastava1607@gmail.com',
'thesnapbookstudio@gmail.com',
'kgauravsinghmi@gmail.com',
'glitfashh@gmail.com',
'bushraqadirbq10@gmail.com',
'rahul.theeffortlesschap@gmail.com',
'amanpratapsinghjnp@gmail.com',
'gunjanbhalika@gmail.com',
'anjumararathod18@gmail.com',
'simplisticlog16@gmail.com',
'sg3132777@gmail.com',
'tgfp03@gmail.com',
'yourinnerspark1@gmail.com',
'maalanchydv@gmail.com',
'richisinghmail@gmail.com',
'ng6qqnmgs7@privaterelay.appleid.com',
'deeksvasdev@gmail.com',
'vaibhavjrmr@gmail.com',
'rojal.bothra99@gmail.com',
'madhusharma271996@gmail.com',
'collab.kuljeet@gmail.com',
'siddhiandmommy@gmail.com',
'sharmaharshal595@gmail.com',
'tanzahuja007@gmail.com',
'sinarkar0@gmail.com',
'surovisaha667@gmail.com',
'rajkhemchand77@gmail.com',
'somyagpt4@gmail.com',
'urvim1693@gmail.com',
'priyankabose3.3.1997@gmail.com',
'gogoishashwatee@gmail.com',
'ankita.extreme@yahoo.co.in',
'jigyasaa141@gmail.com',
'tarikajoshi70@gmail.com',
'aratrikaroy1234@gmail.com',
'gunjan.tanwar2014@gmail.com',
'kitupainully20@gmail.com',
'lambuandskinny@gmail.com',
'nehaattri992@gmail.com',
'hennakhan71@gmail.com',
'hellosaksh@gmail.com',
'sakshipatole0@gmail.com',
'nandanisharma9754@gmail.com',
'shreyakhirwal30@gmail.com',
'mayurikadam1@gmail.com',
'shilpadwivedi396@gmail.com',
'krrishverma943@gmail.com',
'jotwanidiyu@gmail.com',
'deepalibisht036@gmail.com',
'zainabreshamwala2012@gmail.com',
'mhf9hjvxb9@privaterelay.appleid.com',
'thatgirlnupur@gmail.com',
'saurabhchaudhari.work@gmail.com',
'manishakhandelwal309@icloud.com',
'anmolpatnaik27@gmail.com',
'fittpawan@gmail.com',
'shresthaolivia87@gmail.com',
'rishikasaha40@gmail.com',
'divyaguptadg177@gmail.com',
'saumyamalhotra123@gmail.com',
'chickandchique@gmail.com',
'mahekagarwal0511@gmail.com',
'rhymeglass@gmail.com',
'begkhalifa6@gmail.com',
'vatanpotdar.1487@gmail.com',
'samikshasarode12@gmail.com',
'sawant.harshada10@gmail.com',
'avky44@gmail.com',
'ankushsoniya1234@gmail.com',
'mayankgandhi25@gmail.com',
'himachalishootout96@gmail.com',
'ritu.manglani896@gmail.com',
'rekhatomar014@gmail.com',
'vickyvishalkarn199@gmail.com',
'teamnitikapanjwani@gmail.com',
'sushreetabiswas75@gmail.com',
'salluqureshi9654@gmail.com',
'gezondkhush@gmail.com',
'nvinay.rao3@gmail.com',
'smritisaikia5@gmail.com',
'gj.physio@gmail.com',
'spoonnsnap@gmail.com',
'travelhog1tomany@gmail.com',
'himangshusharma07@gmail.com',
'87priyanka.c@gmail.com',
'mansikhandelwalofficial@gmail.com',
'aa2mohinto99@gmail.com',
'payalmishra.collab@gmail.com',
'manvi.bhargava@hotmail.com',
'vishalxstar@gmail.com',
'ghatgeakash257@gmail.com',
'suritachakma16@gmail.com',
'iamshubhangipant@gmail.com',
'nikitamickey999@gmail.com',
'ksanyaaa.25@gmail.com',
'ritsparihar143@gmail.com',
'balaniharsha4@gmail.com',
'adnanusmani35@gmail.com',
'ronita2207@gmail.com',
'adityamishra1907@gmail.com',
'contactsmilesnburps@gmail.com',
'prachi.kalra278@gmail.com',
'actorkuljeetsingh@gmail.com',
'seema11dhiman@gmail.com',
'anchal8853@gmail.com',
'roydona97@gmail.com',
'learnlively@gmail.com',
'rituzainab@gmail.com',
'nmehra997@gmail.com',
'rachanarajpurohit3@gmail.com',
'dristisafar2002@gmail.com',
'aritra.7.official@gmail.com',
'syahi.unboxed@gmail.com',
'krutikakataria02@gmail.com',
'shwetatrip31@gmail.com',
'jyotiagr1793@gmail.com',
'anjaligupta1218@gmail.com',
'akshayaparthibanyt@gmail.com',
'asthasrivastava@gmail.com',
'himanshi.m43@gmail.com',
'shristijaiswal302001@gmail.com',
'deekshagupta02407@gmail.com',
'nivedita.singh1186@gmail.com',
'info.digitaallife@gmail.com',
'kiddiegram.in@gmail.com',
'devsinghrajput8076@gmail.com',
'tiwarisachin2502@gmail.com',
'aishwaryasankhe09@gmail.com',
'khushisachdeva2004.ks@gmail.com',
'smalltownie0512@gmail.com',
'varshagill29@gmail.com',
'monicabisht11@gmail.com',
'spmehta2001@gmail.com',
'diksha.mittal92@gmail.com',
'sarita.parmar28@gmail.com',
'nehasaini206@gmail.com',
'shravanee.satam@gmail.com',
'supriyasingh3217@gmail.com',
'thevibehub2022@gmail.com',
'muskanyadav424@gmail.com',
'arunchauhan5501@gmail.com',
'hkkohli.19@gmail.com',
'vijvandana47@gmail.com',
'shushma.kumari1991@gmail.com',
'anwesha.ayoshna@gmail.com',
'linkedwithfood@gmail.com',
'romika9454@gmail.com',
'hitesha.makemeup@gmail.com',
'sharvaripatil117@gmail.com',
'friskytravelers@gmail.com',
'fernlinda@gmail.com',
'thephantomkid75@gmail.com',
'aarzoomalhotra81@gmail.com',
'ashfaqmallik786@gmail.com',
'moonshineventsbyd@gmail.com',
'ahplvego@gmail.com',
'lifeinaframe.yt@gmail.com',
'swapnil.dwivedi84@gmail.com',
'pragati.6131@gmail.com',
'caroline.mellish93@gmail.com',
'dasmoumi210@gmail.com',
'vaibhavijadhav2707@gmail.com',
'parul.chn@gmail.com',
'himanibansal1004@gmail.com',
'sanjid.me@gmail.com',
'anweshalaha78@gmail.com',
'dhamnandini@gmail.com',
'sisterslifestylediary@gmail.com',
'leeshasarma@gmail.com',
'krishnasrivastava938@gmail.com',
'theleggylass@gmail.com',
'rishikajain1010@gmail.com',
'03.nisha.gupta@gmail.com',
'poetsubhi1@gmail.com',
'parveen.srpm@gmail.com',
'nagavarma72@gmail.com',
'prianca.cutie29@gmail.com',
'ankdolly293@gmail.com',
'rsen041998@gmail.com',
'jainfooodie@gmail.com',
'anubhamutha@yahoo.com',
'saniket297@gmail.com',
'selenophilesoull@gmail.com',
'siddiquishama63@gmail.com',
'mr.arnavkumar.insta@gmail.com',
'sonal1000sonal@gmail.com',
'niharikags156@gmail.com',
'contact.rimmi@gmail.com',
'teedeeing@gmail.com',
'gunjanpurohit572000@gmail.com',
'contactdivyaabhatt@gmail.com',
'jainriya1504@gmail.com',
'agrawalnisha593@gmail.com',
'aditiyadav25032002@gmail.com',
'sejalgaikwad98@gmail.com',
'chiragkhanna247@gmail.com',
'pc5371454@gmail.com',
'bhanukaranam9@gmail.com',
'abdulmaaz02@gmail.com',
'beautyvlog43@gmail.com',
'nidhi060407@gmail.com',
'meghasachanllb@gmail.com',
'akulakeerthana123@gmail.com',
'sarcasticdesihumor@gmail.com',
'komaldamor369@gmail.com',
'singhalpragya23@gmail.com',
'milennialmommie@gmail.com',
'anumodi1432@gmail.com',
'wokenupsid18@gmail.com',
'ghorairiya03@gmail.com',
'lalitadudani120@gmail.com',
'ankitarathod.fit@gmail.com',
'shalininath50@gmail.com',
'lookintomymirror@gmail.com',
'asimapanda52@gmail.com',
'itismerevathi@gmail.com',
'mummyandmivaan@gmail.com',
'rtokas28@gmail.com',
'rakhejatanya@gmail.com',
'abhiraval2611@gmail.com',
'soniyachoudhary1528@gmail.com',
'pritamshisodia89@gmail.com',
'tanu76narve@gmail.com',
'priyankashelke706@gmail.com',
'messagevvignesh@gmail.com',
'sona_mitu@yahoo.co.in',
'poojasngh413@gmail.com',
'sapna.singh589@gmail.com',
'ayeshalakhani123@gmail.com',
'rox.akash0508@gmail.com',
'amanaggarwal040@gmail.com',
'shaunakbale@gmail.com',
'chahatsiddiqui66@gmail.com',
'shivigupta10796@gmail.com',
'salonisingh2810@gmail.com',
'surupandey96@gmail.com',
'poojadhoot17@gmail.com',
'snehamodi89@gmail.com',
'sakshisingh3851@gmail.com',
'girl.with.imaginations@gmail.com',
'salmanneha2@gmail.com',
'criesandgiggles@gmail.com',
'coolpraveenbds@gmail.com',
'djabhikmusic@gmail.com',
'sonali.sisodiya20@gmail.com',
'shubhangivaswani02@gmail.com',
'eshaniaktari7@gmail.com',
'syedrukhsar959@gmail.com',
'shesatirized@gmail.com',
'cyclewalabandaa@gmail.com',
'chaudharyniyati93@gmail.com',
'rachita.saxena93@gmail.com',
'vaishupatil4120@gmail.com',
'yaminiguleria01@gmail.com',
'tanaya.gupta09@gmail.com',
'13dhanjal@gmail.com',
'rashishivhare9@gmail.com',
'heersaga.hh@gmail.com',
'aishgarg28@gmail.com',
'idcmumbai995@gmail.com',
'2019sanjaynegi@gmail.com',
'rhythmsitlani@outlook.com',
'khushikaur1402@gmail.com',
'pushpaknemade9575@gmail.com',
'serenebeautycollective@gmail.com',
'mahuabanerjee3530@gmail.com',
'tanishatamang18@gmail.com',
'singh.arshdeep00@gmail.com',
'divyarokz@hotmail.com',
'komal.pandita1503@gmail.com',
'famvlogsbusiness1@gmail.com',
'thefoodtick@gmail.com',
'anuskanag2003@gmail.com',
'lalwanidhiren@gmail.com',
'21f2000865@student.onlinedegree.iitm.ac.in',
'prernagulati2206@gmail.com',
'c4xvzctcfc@privaterelay.appleid.com',
'sizzymicky3@gmail.com',
'kalash02saxena@gmail.com',
'snehagoyal2310@gmail.com',
'vidushidusadwork@gmail.com',
'kitchenfairy4u@gmail.com',
'bhumikanewlove@gmail.com',
'jainarpita0298@gmail.com',
'dikshitasahni1@gmail.com',
'21nazz.khan@gmail.com',
'ashikulal0598@gmail.com',
'hungerluxe@gmail.com',
'harshitpandey9@gmail.com',
'ammakeupstudios@gmail.com',
'saurabhy2jno@gmail.com',
'ftbaddictions@gmail.com',
'ypnfv2szdr@privaterelay.appleid.com',
'officialchandnipradhan@gmail.com',
'thefashionincentive@gmail.com',
'iamdjkalp@gmail.com',
'riyanagpal86@gmail.com',
'mohitwatwanii@gmail.com',
'jashnani.com@gmail.com',
'aanayapanchal007@gmail.com',
'parriii3003@gmail.com',
'muskanhrajwani23@gmail.com',
'deep89777@gmail.com',
'priyanka.2112singh@gmail.com',
'sulbhabathwal@gmail.com',
'jasmeet9147@gmail.com',
'aakashsoni23082000@gmail.com',
'mysistertaughtme@gmail.com',
'mehuldugar.md@gmail.com',
'4d7t9y6hm4@privaterelay.appleid.com',
'ammaraazmi@ymail.com',
'8d576h7f5f@privaterelay.appleid.com',
'priyankad.july@gmail.com',
'nidhijainkucheria@gmail.com',
'tarun4266@gmail.com',
'surbhi.bagai@gmail.com',
'4gt99k2mmm@privaterelay.appleid.com',
'pariinshah79@gmail.com',
'wasimafsar2001@gmail.com',
'apeksharathore12@gmail.com',
'amanpreettwork@gmail.com',
'golumamnani@gmail.com',
'stylebyneet@gmail.com',
'arunghorrela@gmail.com',
'payalnandi12345@gmail.com',
'addi.tla.07@gmail.com',
'riyalobo26@gmail.com',
'tharwani.jimmy@gmail.com',
'ric.laha@gmail.com',
'silkyarora1401@gmail.com',
'ra.raviarora1995@gmail.com',
'manishac133@gmail.com',
'princebahree@gmail.com',
'sahibakaur012@gmail.com',
'nadia_m_dasilva@yahoo.co.in',
'bandita@mundial.in',
'chefstouch.2020@gmail.com',
'chowdarymadhu65@gmail.com',
'prernajain882@gmail.com',
'nrjrwat@gmail.com',
'devendra1111agarwal@gmail.com',
'rakhejatanya.rrps@gmail.com',
'helloaahanadutt@gmail.com',
'johnny230892@gmail.com',
'bhatiahoney95@gmail.com',
'shettykushi008@gmail.com',
'bhavnasharma458@gmail.com',
'tamaralashvi@yahoo.com',
'priya628900@gmail.com',
'ashishchikate2018@gmail.com',
'geetasfoodielife@gmail.com',
'gupshupwithgandhali@gmail.com',
'anuditapaul78@gmail.com',
'ghunjain1@gmail.com',
'indi_ra@yahoo.com',
'piyushroy31430@gmail.com',
'sridevi.didwania@gmail.com',
'mohrajya@gmail.com',
'payalgomez.pt@gmail.com',
'rajhimanshu.2712@gmail.com',
'ajaymalviyak66@gmail.com',
'arora.abhishekk@gmail.com',
'bhartihimanshu59@gmail.com',
'vivasvankrishna@gmail.com',
'faizu84@yahoo.com',
'susmithasony45@gmail.com',
'rupapaswan46@gmail.com',
'poojayogeshgoel@gmail.com',
'pkpooji88@gmail.com',
'priya19kapoor@gmail.com',
'officialpoojarajput@gmail.com',
'manishmofficialz@gmail.com',
'singhlions@gmail.com',
'shruti.chhabra6@gmail.com',
'v.triptivlogs@gmail.com',
'hemamanu025@gmail.com',
'goel1980seema@gmail.com',
'cegogey928@activesniper.com',
'bhumiverma10@gmail.com',
'kanshri26@gmail.com',
'prithikaa03@gmail.com',
'afiyafarjana16@gmail.com',
'shayosreesaha1997@gmail.com',
'arshiyaac1111@gmail.com',
'amitmahi000@gmail.com',
'singh22pinky@gmail.com',
'anushka2004bhowmick@gmail.com',
'bshcttty5y@privaterelay.appleid.com',
'arnabpapu@gmail.com',
'gopalpandey7073@gmail.com',
'nupur20.deshmukh@gmail.com',
'shaifaligupta007@gmail.com',
'abhinav.victor@gmail.com',
'ritukochar123@gmail.com',
'raheja.ankita19@gmail.com',
'buenoglow@gmail.com',
'sakshiaggarwalmakeovers@gmail.com',
'kavyakapur01@gmail.com',
'bhavya.makhija12@gmail.com',
'reyanshnayak95@gmail.com',
'janhavixx@gmail.com',
'nehakarmakar6@gmail.com',
'simran.mishrikoti12@gmail.com',
'rangrej260@gmail.com',
'muskanprajapati7217@gmail.com',
'rishirajrox03@gmail.com',
'jaisuniyara@gmail.com',
'patra.prosenjit4@gmail.com',
'jovitaredmimail@gmail.com',
'mayankrehani72@gmail.com',
'rgraut31@gmail.com',
'anoushka8095@gmail.com',
'jainshivani914@gmail.com',
'soumilipatra13@gmail.com',
'thakuraryaveersinghmanhas@gmail.com',
'soniachaturvedi66@yahoo.com',
'vineetabalwani@gmail.com',
'www.jasmeetsahni.com@gmail.com',
'ayushiowdhwall710@gmail.com',
'archanaagarwal1050@gmail.com',
'sassyshivangi226@gmail.com',
'donutstopeating8@gmail.com',
'namratathorve1235@gmail.com',
'jovin067.js@gmail.com',
'bhumikabofficial@gmail.com',
'animesh+bm+influencer@gmail.com',
'shehlakhan1247@gmail.com',
'jazz2307sheikh@gmail.com',
'simrandhiman0306@gmail.com',
'sarishti.katyal@gmail.com',
'bhaveshdpunjabi@gmail.com',
'barshahait@gmail.com',
'nidhishooter@gmail.com',
'dixitmanorama2019@gmail.com',
'bobynagar4@gmail.com',
'hrithikdedha007@gmail.com',
'kabita9561@gmail.com',
'parihararchana17@gmail.com',
'5tdfn8kgh6@privaterelay.appleid.com',
'sudiptabanerjee.manager@gmail.com',
'agricultureraj7051@gmail.com',
'stylishsanu28@gmail.com',
'suniltams@gmail.com',
'poorvisahni11@gmail.com',
'dutisaha809@gmail.com',
'kvidhi07@gmail.com',
'mr.foodieofficial@gmail.com',
'curvymom15@gmail.com',
'prapti.jagtap2005@gmail.com',
'aashkashah39@gmail.com',
'rheamalvi08@gmail.com',
'sparsh.allawadi123456@gmail.com',
's5q457nzgk@privaterelay.appleid.com',
'ilymtmnb@gmail.com',
'himanshusethi549@gmail.com',
'meghasundhyabisht27@gmail.com',
'priyanshu730tiwari@gmail.com',
'naseemsayed123467@gmail.com',
'thefantasticmommy@gmail.com',
'mahimahitha72@gmail.com',
'swapnapurti786@gmail.com',
'momnbabydiaries@gmail.com',
'yuvakshi070collab@gmail.com',
'knaveen6767@gmail.com',
'nickkita.shome@gmail.com',
'arora.panjabi01@gmail.com',
'bhaveshrathod771@gmail.com',
'4002anandkumar@gmail.com',
'jneha359@gmail.com',
'sinha.anjuri@gmail.com',
'j7cmv7hqht@privaterelay.appleid.com',
'sapnadighliya@gmail.com',
'sharmahiteshrajesh@gmail.com',
'tina.das13@icloud.com',
'biz.gyrogod@gmail.com',
'sanghapriya.ghosh@gmail.com',
'her.m.a.says@gmail.com',
'atulporwal23@gmail.com',
'thebongfashion@gmail.com',
'theworldofanamika@gmail.com',
'soumilihalder588@gmail.com',
'pragyaofficial26@gmail.com',
'vibranthope11@gmail.com',
'harshkumar552002@gmail.com',
'sameer844628@gmail.com',
'kavyamethi@gmail.com',
'furorfever@gmail.com',
'maahimaurya26@gmail.com',
'krishnas3265@gmail.com',
'foodiegoodieeee@gmail.com',
'dimpal.panchal@gmail.com',
'swetharavindran96@gmail.com',
'rohitt1409@gmail.com',
'sampathk.actor@gmail.com',
'yamaahilko1994@gmail.com',
'shikhagupta.sg2211@gmail.com',
'sarmisthamanna68@gmail.com',
'leoraadsouzaa@gmail.com',
'riya45492@gmail.com',
'snehs130@gmail.com',
'thevoguecuddles@gmail.com',
'eveeenemo@gmail.com',
'mauryagaurav186@gmail.com',
'anuragvermawork@gmail.com',
'simranrohra7@gmail.com',
'devil.in.dv@gmail.com',
'jajukrishna16@gmail.com',
'siasharma24@gmail.com',
'darshikaprakash121@gmail.com',
'prashantsameer022@gmail.com',
'amyamuu@gmail.com',
'ramandeep1720@gmail.com',
'debsandip59@gmail.com',
'akritiasija90@gmail.com',
'anukritivyas18893@gmail.com',
'zeelohan@rocketmail.com',
'sonimaahi100@gmail.com',
'tanishasehgal913@gmail.com',
'swatiprakashjha89@gmail.com',
'pcjain1977@gmail.com',
'nimra.com07@gmail.com',
'hiralp9764@gmail.com',
'kajaltomer05@gmail.com',
'r.bhatheja22@gmail.com',
'mridulkhanna2312@gmail.com',
'nstreetfashion@gmail.com',
'deepikasw1@gmail.com',
'business@siddhantbansal.in',
'travelocorn@gmail.com',
'zvzdcxzrfk@privaterelay.appleid.com',
'priya.bipinpandya848@gmail.com',
'suhina.chakraborty05@gmail.com',
'pch0uhan5432@gmail.com',
'bhumilratiya04@gmail.com',
'parmi.mermaid@gmail.com',
'foodysizzle@gmail.com',
'sudayabhanu2001@gmail.com',
'trivediroshni2@gmail.com',
'nimra.nimmo16@gmail.com',
'collaboratewithcm@gmail.com',
'shalakap02@gmail.com',
'babarakshay.ab@gmail.com',
'kaurt0805@gmail.com',
'malgwaarchi@gmail.com',
'pandacraze338@gmail.com',
'nami007son@gmail.com',
'sadanandtawde325@gmail.com',
'roshan200555@gmail.com',
'ramanjot17.rk@gmail.com',
'akanksha06chavan@gmail.com',
'beautyandgoodvibes@gmail.com',
'drshreyasankhe@gmail.com',
'brajeshmailsite@gmail.com',
'aryaankita462@gmail.com',
'joshipriyanshi.38@gmail.com',
'tanyaadvani@gmail.com',
'roshnikesharwani@gmail.com',
'rajpalaanjna402@gmail.com',
'poojapasalkar.15@gmail.com',
'payalmalik17@gmail.com',
'aroraneha237@gmail.com',
'farhana.p@hotmail.com',
'kashyapmayank303@gmail.com',
'abuzermohammadkhan111@gmail.com',
'ateetinsta@gmail.com',
'shrutimajumdarr@gmail.com',
'shruthipnayak@gmail.com',
'business.vidhigautam@gmail.com',
'sharma.pallavie15@gmail.com',
'vijaya.bairagi06@gmail.com',
'prakriti15@gmail.com',
'themombliss@gmail.com',
'rjohri99@gmail.com',
'nishatfatima78@gmail.com',
'sohandalaxmi70@gmail.com',
'mitalij2019@gmail.com',
'chicstylefeed@gmail.com',
'ahamedrizwan006@gmail.com',
'sucharitadas7530@gmail.com',
'vsnalbalwar@gmail.com',
'madhulikanewgirl@gmail.com',
'womanwhowanderz@gmail.com',
'journalist.harshtrivedi@gmail.com',
'swaesumanpasayat@gmail.com',
'navneetgambhir24@gmail.com',
'siddiaqa@gmail.com',
'sumitnalawadee@gmail.com',
'goproeatsbusiness@gmail.com',
'ayshkhan47@gmail.com',
'tridipathak10@gmail.com',
'shaggysworld1105@gmail.com',
'ayshasultan97@gmail.com',
'ms.aartipvt@gmail.com',
'influencerkamran@gmail.com',
'pallyabikanandi@gmail.com',
'hy4g59rz28@privaterelay.appleid.com',
'yashvidalal05@gmail.com',
'lifewithyuvika.business@gmail.com',
'bobbysingh147963@gmail.com',
'doctorsabaa@gmail.com',
'abhajain.collab@gmail.com',
'himanshimordani@gmail.com',
'jaipurbhukkadgirl@gmail.com',
'rupa2012roy@gmail.com',
'jyash2824@gmail.com',
'ourglamsoul@gmail.com',
'radhika199327@gmail.com',
'sagarrabari11@gmail.com',
'hz7szfsyrd@privaterelay.appleid.com',
'workandblog1@gmail.com',
'thebarebond@gmail.com',
'iamhritam@gmail.com',
'fr57hx6q8r@privaterelay.appleid.com',
'rasikathakare0315@gmail.com',
'barnwal.tarun5@gmail.com',
'kgurnish10@gmail.com',
'shweta.tahlani@gmail.com',
'saimon@devdactic.com',
'stasmiya96@gmail.com',
'manager.pablodutta@gmail.com',
'tinadas2111@gmail.com',
'sabhyata.thapa.31@gmail.com',
'shanavazkhanb0786@gmail.com',
'juhijain1368@gmail.com',
'veidehii@gmail.com',
'rutvikved@gmail.com',
'deep101makeover@gmail.com',
'missflorocinabusiness@gmail.com',
'kwayne197@gmail.com',
'tanyabist14@gmail.com',
'collaboration1031996@gmail.com',
'kazim4377@gmail.com',
'kumarilaxmi53800@gmail.com',
'skincare.stories21@gmail.com',
'supriya.supriya.gaikwad@gmail.com',
'becky.dza@gmail.com',
'sunilgoyat11111@gmail.com',
'sohailfitnessvlg@gmail.com',
'nidhiyukti1984@gmail.com',
'sayerivi08@gmail.com',
'vsvbk477@gmail.com',
'sandeepkholiya36@gmail.com',
'aparnathinkings@gmail.com',
'tanvimohile30@gmail.com',
'hamsterswagger@gmail.com',
'me.aameer@gmail.com',
'cricket.lover419@gmail.com',
'meerachugh98@gmail.com',
'simmi8727@gmail.com',
'swatika1234@yahoo.com',
'srishtigupta3@gmail.com',
'dishantpatel102@gmail.com',
'negianjali828@gmail.com',
'sakshirekhi0@gmail.com',
'pritma.16@gmail.com',
'sapnakhatwani83@gmail.com',
'priyankamalhotra724@gmail.com',
'royayantika2110@gmail.com',
'stylishcreations7201@gmail.com',
'missharshala@gmail.com',
'shreyasisarkar@hotmail.com',
'enquiregarima99@gmail.com',
'collabwithaish@gmail.com',
'sahilikamble04@gmail.com',
'bongiefoodie@gmail.com',
'jyotikarthik09@gmail.com',
'mutrejarishab0@gmail.com',
'seemajeekibeti@gmail.com',
'meghadhar25@gmail.com',
'gwaliorfoodsters@gmail.com',
'anushabhattacharya26@gmail.com',
'prashionfreaks@gmail.com',
'verma.shivani5789@gmail.com',
'buntwalr@gmail.com',
'singh.divya099@gmail.com',
'glitterglowishreviews@gmail.com',
'positiveflavor@gmail.com',
'ayanchoudhary.fit@gmail.com',
'43uzzi@gmail.com',
'bhawnamehra874@gmail.com',
'anujalatpate15@gmail.com',
'q56sqkv48b@privaterelay.appleid.com',
'tamannak2305@gmail.com',
'thewoman.on.yt@gmail.com',
'zoyanationmakeovers@gmail.com',
'aneez.me@gmail.com',
'meghna.rathour@gmail.com',
'rutikrajurathod@gmail.com',
'yashikabhathela143@gmail.com',
'mrgv1218@gmail.com',
'cseyyone@gmail.com',
'janvibharti404@gmail.com',
'deepaliborade84@gmail.com',
'pratibha.sngh51@gmail.com',
'moreekta77@gmail.com',
'daliaghoshofficial@gmail.com',
'aroma.suman3264@gmail.com',
'taniyadebnath4@gmail.com',
'thevogueandfit@gmail.com',
'yashkanojia2510@gmail.com',
'mg7766057@gmail.com',
'ingoleanuradha23@gmail.com',
'ugcglam07@gmail.com',
'swatikapil26@gmail.com',
'chauhanpriya337@gmail.com',
'reveusestyle@gmail.com',
'nehaasaran@gmail.com',
'dhwani.vora2791@gmail.com',
'ritikagupta5566@gmail.com',
'purimommy@gmail.com',
'shaifi.tyagi@gmail.com',
'nabiyalj1@gmail.com',
'moonlightwithin22@gmail.com',
'jadavvmayuri@gmail.com',
'pradeepofficial37@gmail.com',
'anantikasen@gmail.com',
'khadijahjamal.ua@gmail.com',
'abhineshpratapsingh786@gmail.com',
'bloomwithanjli@gmail.com',
'missclassynova@gmail.com',
'sushmitasinghgkp30@gmail.com',
'ashu2002jain@gmail.com',
'simransonaal@gmail.com',
'imcoolvikasyadav@gmail.com',
'krishnamakwana1999@gmail.com',
'sushreem05@gmail.com',
'rk.rupesh232000@gmail.com',
'shruti.atul.tuli@gmail.com',
'aroraaanchal2207@gmail.com',
'teesandtiaras123@gmail.com',
'ghazli10saba@gmail.com',
'shiv999777@gmail.com',
'mansurinida097@gmail.com',
'patelmustafa6@gmail.com',
'vhritick1@gmail.com',
'manasi.mali.520@gmail.com',
'workwithaashi@gmail.com',
'rawalharita71@gmail.com',
'annu237188@gmail.com',
'tarushatj@gmail.com',
'aadi1999u@gmail.com',
'harsheenkaurofficial@gmail.com',
'roumita2018singha@gmail.com',
'asheetripathi00@gmail.com',
'hubwanderers@gmail.com',
'jyotigorai206@gmail.com',
'runawayfoodies@gmail.com',
'whogitanjali@gmail.com',
'shalinishekhawat500@gmail.com',
'ishakalal9004@gmail.com',
'riyabansal98@gmail.com',
'nishchitha6111@gmail.com',
'meghakhannaleo27@gmail.com',
'tosifkhan9423@gmail.com',
'mahisingh2111@gmail.com',
'noorain.arsh@gmail.com',
'sonali.sampangi@gmail.com',
'shobhomitag@gmail.com',
'sharma.divya2050@gmail.com',
'himangshusharma0307@gmail.com',
'akshatgupt0@gmail.com',
'naks123@gmail.com',
'info.tinasharma11@gmail.com',
'kc143.kv@gmail.com',
'oindrila.blogpost@gmail.com',
'diningwithdoctor@gmail.com',
'mohitandrohit000@gmail.com',
'bhavnadharamchandani@icloud.com',
'shreyabakshi@gmail.com',
'thatprettyproject@gmail.com',
'riyas206112@gmail.com',
'shilpijain1982@gmail.com',
'thestreetfoodaddict@gmail.com',
'manish20@gmail.com',
'sakshinayak917@gmail.com',
'guvvalalavanya27@gmail.com',
'rashdeepgabadia@gmail.com',
'mohikaraina1102@gmail.com',
'ashu.kamadi75@gmail.com',
'vanshikasingla23@gmail.com',
'5vh576nsdp@privaterelay.appleid.com',
'fashion.plugin09@gmail.com',
'muskaansingh081@gmail.com',
'samruddhij@ymail.com',
'muskankhatri333@gmail.com',
'dipikaagoyal234@gmail.com',
'ugcbigsis7@gmail.com',
'purandharem@gmail.com',
'vorakinjal03@gmail.com',
'ehsaas1625@gmail.com',
'vaishvitavu@gmail.com',
'minakshidhiman632@gmail.com',
'2bf8frw5vz@privaterelay.appleid.com',
'jdbc9rjqxg@privaterelay.appleid.com',
'sreetamaa88@gmail.com',
'ninad1@mailinator.com',
'michaelajay07@gmail.com',
'remoaakash40@gmail.com',
'sachan.mrinalini@gmail.com',
'manthhansheth@outlook.com',
'mrunalsurve1@gmail.com',
'b.voyagelife@gmail.com',
'vandanakr12344@gmail.com',
'kdeepali947@gmail.com',
'jaindarshit20@gmail.com',
'12poojad34@gmail.com',
'sonalikeshari76@gmail.com',
'anishamallik10@gmail.com',
'nehawadekar22@gmail.com',
'gaganakashmidha@gmail.com',
'bongbeauty.sumona@gmail.com',
'sabchef16@gmail.com',
'shefalijain.93@gmail.com',
'ritikanawani@gmail.com',
'sharma.megha908@gmail.com',
'payalnandy2@gmail.com',
'kirtikaushik248@gmail.com',
'mitha.mitz@gmail.com',
'sweetyshreya424@gmail.com',
'afterschooltocollege@gmail.com',
'punnakiduniya@gmail.com',
'rajdeepboral00@gmail.com',
'sonya.vajifdar@gmail.com',
'atulporwal24@gmail.com',
'rastogirakhi13@gmail.com',
'thecehamarnation@gmail.com',
'ishikashaw148@gmail.com',
'avantikanayak68184@gmail.com',
'hk.boxerbhai@gmail.com',
'teamvartikanangia@gmail.com',
'ayushraj8434719149@gmail.com',
'riyxchchawla252001@gmail.com',
'contentcreatorpranjali@gmail.com',
'shubhamawasthi199@gmail.com',
'nikitapareek59@gmail.com',
'tejazzvini@gmail.com',
'info@amreenchadha.com',
'mohitakamra@gmail.com',
'minieodrama@gmail.com',
'ankitasaini121997@gmail.com',
'nadiakohli@gmail.com',
'micchimisriya36@gmail.com',
'stylewedsfashion21@gmail.com',
'foodiesince2003@outlook.com',
'issha.manchanda@gmail.com',
'iswaryam@gmail.com',
'siddharth15jain@icloud.com',
'sparklingbeauty27@gmail.com',
'spragati794@gmail.com',
'kulkarniapoorva94@gmail.com',
'kumarinishi461@gmail.com',
'sharma.anand0090@gmail.com',
'work.maitrirkhatri15@gmail.com',
'sarubhatia6@gmail.com',
'suchi91saluja@gmail.com',
'pixifemale@gmail.com',
'bhavika0002@gmail.com',
'dimpal56udr@gmail.com',
'rocksaansh@gmail.com',
'pooja.firstserve@gmail.com',
'hrithiksinghkapoor@gmail.com',
'theshiviiii21@gmail.com',
'vu4f1819070@pvppcoe.ac.in',
'healthydonut0@gmail.com',
'ragininanda309@gmail.com',
'karthegan@gmail.com',
'arjwam2005@gmail.com',
'neha.vasaini@gmail.com',
'vathreshivi@gmail.com',
'sweta.agarwal727@gmail.com',
'namrataupadya@gmail.com',
'ailexnomii@gmail.com',
'vsnalbalwar17@gmail.com',
'praneemagotra121@gmail.com',
'www.manraj@gmail.com',
'poojapuri3012@gmail.com',
'dehradunclub5@gmail.com',
'surindersinsunny@gmail.com',
'thefoodiegirlmumbai@gmail.com',
'pushpa.vila@gmail.com',
'ankitalakhmani1@gmail.com',
'shivanisobti1987@gmail.com',
'alpamaheshwari3131@gmail.com',
'rachnadutta66@gmail.com',
'singhakemjot@gmail.com',
'ratnikavyas@gmail.com',
'maditi490@gmail.com',
'sakshicious@gmail.com',
'ishitakhattar1@gmail.com',
'moraltalks@gmail.com',
'fmundra@gmail.com',
'saijatin30@gmail.com',
'sariyu.sona96@gmail.com',
'mitalikasera3432@gmail.com',
'shadabmansooro9@gmail.com',
'beolive.moon@gmail.com',
'kamaldhir1999@gmail.com',
'makeupcraftbyjabeen@gmail.com',
'spoorthi.vn8@gmail.com',
'savvychakrabortyofficial@gmail.com',
'shreshthasharma07@gmail.com',
'deepshikha26622@gmail.com',
'chetnasharma48523@gmail.com',
'himaniaroraofficial@gmail.com',
'rohitmavle007@gmail.com',
'nikitajain1010.nj@gmail.com',
'prettylilthingss1@gmail.com',
'chiyamuskan@gmail.com',
'ketodietrules55@gmail.com',
'pranisaghosh@gmail.com',
'theknampage.collabs@gmail.com',
'tinkutina1977@gmail.com',
'bichitrasrivastava@gmail.com',
'mkarmakar933@gmail.com',
'sahatanushree749@gmail.com',
'nehakrisnasharma@gmail.com',
'subratakrlodh@gmail.com',
'mini.chadha03@gmail.com',
'priyankajayas17@gmail.com',
'himanibhardwaj84@gmail.com',
'kapil.saraswat981@gmail.com',
'pratibhakardam@gmail.com',
'suhanaparween29@gmail.com',
'hellosurosree@gmail.com',
'shbhmgupta26@gmail.com',
'heerkarnani@gmail.com',
'harpal.1534@gmail.com',
'mariyaphotowala1@gmail.com',
'salininath6@gmail.com',
'meetwadhwani02@gmail.com',
'rohitdushing10@gmail.com',
'shagufisiddiqui4@gmail.com',
'mishra.ankit1310@gmail.com',
'akyabhinav2003@gmail.com',
'babitaharwani19@gmail.com',
'kartik.beingsamaritan@gmail.com',
'desaishraddha97@gmail.com',
'tanwar.chetana123@gmail.com',
'sudhatiwari8936@gmail.com',
'naupaneankita@gmail.com',
'taneja.rizul7@gmail.com',
'asmita.sge@gmail.com',
'disha.goyal2010@gmail.com',
'parmsodhi94@gmail.com',
'zgd5jnywfq@privaterelay.appleid.com',
'deepalirathore954@gmail.com',
'krishty.attal@gmail.com',
'raznasfotografia@gmail.com',
'sherinsisodiya@gmail.com',
'pufgirl1@gmail.com',
'jessicacarrielee@gmail.com',
'shreyaboxi3@gmail.com',
'jbfpqq9vcd@privaterelay.appleid.com',
'kjainisha@gmail.com',
'twinksgupta@gmail.com',
'valkunde.mayur97@gmail.com',
'patelriddhi221@gmail.com',
'shreyu1702@gmail.com',
'jasgunkaur09@gmail.com',
'jayashreesaikia01@gmail.com',
'romeer22@gmail.com',
'joviferns21097@gmail.com',
'fareha.9@gmail.com',
'nicklodha111@gmail.com',

        ];


echo '<pre>';
print_r(implode(',',$emails));
exit;








exit('one');
        $niches = DB::table('category')
        ->pluck('name','id')
        ->toArray();

        $influencers = DB::table('influencers')
        // ->select('id','niche')
        // ->whereIn('id',[2464,2463,2462,2461,2460,2459,2458,2457,2456,2455,2454,2453,2452,2451,2450,2449,2448,2447,2446,2445,2444,2443,2442,2441,2440,2439,2438,2437,2436,2435])
        ->get();


$userNiche = 'Art & Animation,Beauty, Cosmetic & Personal Care,Brand,Digital Creator,DIY, How-To & Design,Education,Entrepreneur, Start-up & Business,Fashion & Lifestyle,Food & Beverages,Gadgets & Tech,Travel';

    $nicheIdArr = [];
    $tempNum=0;
    echo '<pre>';
    foreach($influencers as $influencer){
        // print_r($influencer);
        // exit();
        $userNiche = $influencer->niche;
        $num=0;
        foreach($niches as $id=>$niche){
            if(str_contains($userNiche, $niche)){
                $num++;
                $tempNum++;
                // print_r($id);
                // print_r('<br>');
                // $nicheIdArr[$influencer->id][$num]['category_id'] = $id;
                // $nicheIdArr[$influencer->id][$num]['influencer_id'] = $influencer->id;
                // $nicheIdArr[$influencer->id][$num]['niche'] = $influencer->niche;

                $nicheIdArr[$tempNum]['category_id'] = $id;
                $nicheIdArr[$tempNum]['influencer_id'] = $influencer->id;
                // $nicheIdArr[$tempNum]['niche'] = $influencer->niche;

            }
        }
    }

    // DB::table('influencer_category_id')->insert($nicheIdArr); //

print_r($nicheIdArr);
// print_r($userNiche);
// print_r($niches);

exit('Jai ho');

        // Art, DIY & Creativity
        // Beauty, Cosmetic & Personal Care
        // Business, Entrepreneurship & Finance
        // Cinema, Actors/Actresses
        // DIY, How-To & Design
        // Entrepreneur, Start-up & Business
        // Fitness, Gym & Yoga
        // Fitness, Health & Wellness
        // Home, Living & Interior


        $users = DB::table('influencers')
        ->select('id','email','niche')
        ->where('niche','not like','%||%')
        // ->where('niche','like','%Beauty, Cosmetic & Personal Care%')
        ->where('niche','like','%Fashion & Lifestyle%')
        // ->where('niche','like','%Fitness, Gym & Yoga%')
        // ->where('niche','like','%Cinema, Actors/Actresses%')
        ->get();

        $nicheArr = [];
        foreach($users as $user){
            $explodeArr  = explode(',',$user->niche);
            $nicheArr[count($explodeArr)][$user->id] = $user->niche;

        }
        echo '<pre>';
        print_r($nicheArr);
        $updateNicheArr = [];
            // $updateNicheArr[337] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Fashion & Lifestyle||Fitness, Gym & Yoga';
            // $updateNicheArr[85] = 'Beauty, Cosmetic & Personal Care||Digital Creator, Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages';
            // $updateNicheArr[179] = 'Beauty, Cosmetic & Personal Care||Digital Creator, Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages';
            // $updateNicheArr[180] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Travel||Motivational / Inspirational';
            // $updateNicheArr[293] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages||Music';
            // $updateNicheArr[307] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages||Travel';
            // $updateNicheArr[337] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Fashion & Lifestyle||Fitness, Gym & Yoga';
            // $updateNicheArr[1386] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages||Travel';
            // $updateNicheArr[1862] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Product Review||UGC Creators';
            // $updateNicheArr[2115] = 'Beauty, Cosmetic & Personal Care||Dancer, Fashion & Lifestyle||Fitness, Gym & Yoga||Travel';
            // $updateNicheArr[2153] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Luxury & High-End Lifestyle||Travel';

            // $updateNicheArr[208] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga';
            // $updateNicheArr[1266] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga';
            // $updateNicheArr[2432] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga';

            // $updateNicheArr[1208] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages|| Photography||Travel';
            // $updateNicheArr[1463] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Health||Travel||Music';
            // $updateNicheArr[1464] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Travel';
        // ];

// $updateNicheArr[88] = 'Beauty, Cosmetic & Personal Care||Brand||Dancer||Digital Creator||DIY, How-To & Design||Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages||Gadgets & Tech||Gaming||Photography||Travel||Music';

// $updateNicheArr[176] = 'Beauty, Cosmetic & Personal Care||Brand||Digital Creator||Education||Fashion & Lifestyle||Fitness||Gym & Yoga||Food & Beverages||Gadgets & Tech||Travel||Public Figure / Celebrity';

// $updateNicheArr[287] = 'Automobiles||Beauty, Cosmetic & Personal Care||Digital Creator||Education||Fashion & Lifestyle||Finance & Investment||Fitness, Gym & Yoga||Food & Beverages||Gadgets & Tech||Travel';

// $updateNicheArr[1421] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand, Fashion & Lifestyle||Fitness, Gym & Yoga||Food & Beverages||Gadgets & Tech||Health||Parenting||Product Review';

// $updateNicheArr[2333] = 'Animals & Pets||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Gym & Yoga||Hair Care||Home, Living & Interior||Kitchen / Cooking||Pets & Animals||UGC Creators';

// $updateNicheArr[340] = 'Beauty, Cosmetic & Personal Care||Education||Entrepreneur||Start-up & Business||Fashion & Lifestyle||Finance & Investment||Fitness, Gym & Yoga||Food & Beverages||Gadgets & Tech||Gaming||Travel||Public Figure / Celebrity||Music';

// $updateNicheArr[386] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand, Fashion & Lifestyle||Fitness, Gym & Yoga||Travel||Motivational / Inspirational';


    // $updateNicheArr[5] = 'Automobiles||Beauty, Cosmetic & Personal Care';
    // $updateNicheArr[18] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[53] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[59] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[63] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[69] = 'Beauty, Cosmetic & Personal Care||Photography';
    // $updateNicheArr[70] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[86] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[91] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[94] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[105] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyl;e';
    // $updateNicheArr[116] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[127] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[136] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[140] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle;';
    // $updateNicheArr[142] = 'Beauty, Cosmetic & Personal Care||Photography';
    // $updateNicheArr[171] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[181] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[188] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[189] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[195] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[196] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[232] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[242] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[257] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[268] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[277] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[281] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[299] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[300] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[308] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[333] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[349] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[357] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[358] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[361] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[380] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[383] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[430] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[437] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[440] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[441] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1231] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1240] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1254] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1260] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1265] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1268] = 'Beauty, Cosmetic & Personal Care||Travel';
    // $updateNicheArr[1280] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1284] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1295] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1313] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1318] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1341] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1356] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1366] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1373] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1398] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1404] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1405] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1419] = 'Beauty, Cosmetic & Personal Care||Travel';
    // $updateNicheArr[1423] = 'Beauty, Cosmetic & Personal Care||Parenting';
    // $updateNicheArr[1434] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1450] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[1515] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1523] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[1530] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1591] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1613] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1617] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1638] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1654] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1655] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1690] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1697] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1722] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1724] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[1735] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1736] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1742] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1745] = 'Beauty, Cosmetic & Personal Care||Product Review';
    // $updateNicheArr[1749] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1754] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1755] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[1761] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[1770] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1772] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1777] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1780] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1796] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1798] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[1803] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1811] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1816] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1822] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1850] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1857] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1875] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1883] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1889] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1894] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1916] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1927] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[1928] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1952] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1960] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1965] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[1987] = 'Beauty, Cosmetic & Personal Care||Review & Recommendation Creators';
    // $updateNicheArr[2021] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2040] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2047] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2054] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2069] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2107] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2124] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2169] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2177] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2179] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2181] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2182] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2186] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[2190] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2194] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2201] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[2204] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[2227] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2249] = 'Beauty, Cosmetic & Personal Care||Hair Care';
    // $updateNicheArr[2256] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2258] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[2261] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2263] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2266] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2277] = 'Beauty, Cosmetic & Personal Care||Digital Creator';
    // $updateNicheArr[2278] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2285] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2286] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2301] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2318] = 'Beauty, Cosmetic & Personal Care||UGC Creators';
    // $updateNicheArr[2320] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2334] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2353] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2401] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[2419] = 'Beauty, Cosmetic & Personal Care||UGC Creators';


    // $updateNicheArr[10] = 'Beauty, Cosmetic & Personal Care||Fitness, Gym & Yoga';
    // $updateNicheArr[47] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[49] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle';
    // $updateNicheArr[66] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[67] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[79] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[118] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Photography';
    // $updateNicheArr[129] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[141] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[147] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[169] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle';
    // $updateNicheArr[191] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[194] = 'Automobiles||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[210] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[234] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[251] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle';
    // $updateNicheArr[254] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[264] = 'Beauty, Cosmetic & Personal Care||Brand||Motivational / Inspirational';
    // $updateNicheArr[284] = 'Beauty, Cosmetic & Personal Care||Food & Beverages||Travel';
    // $updateNicheArr[286] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[370] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[387] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[398] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[406] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[439] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1242] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[1251] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Public Figure / Celebrity';
    // $updateNicheArr[1271] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[1291] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[1330] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design';
    // $updateNicheArr[1344] = 'Beauty, Cosmetic & Personal Care||Dancer||Fashion & Lifestyle';
    // $updateNicheArr[1376] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[1388] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design';
    // $updateNicheArr[1389] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design';
    // $updateNicheArr[1392] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[1401] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[1442] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1449] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[1455] = 'Beauty, Cosmetic & Personal Care||Content Review||Fashion & Lifestyle';
    // $updateNicheArr[1475] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[1490] = 'Animals & Pets||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle';
    // $updateNicheArr[1491] = 'Beauty, Cosmetic & Personal Care||Parenting, Product Review';
    // $updateNicheArr[1499] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Health';
    // $updateNicheArr[1521] = 'Beauty, Cosmetic & Personal Care||Brand||Content Review';
    // $updateNicheArr[1575] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1577] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1621] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[1640] = 'Art, DIY & Creativity||Beauty, Cosmetic & Personal Care';
    // $updateNicheArr[1683] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[1701] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Product Review';
    // $updateNicheArr[1716] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[1744] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[1763] = 'Beauty, Cosmetic & Personal Care||Content Review||Fashion & Lifestyle';
    // $updateNicheArr[1765] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Luxury & High-End Lifestyle';
    // $updateNicheArr[1767] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Culinary';
    // $updateNicheArr[1804] = 'Beauty, Cosmetic & Personal Care||Content Review, UGC Creators';
    // $updateNicheArr[1843] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1946] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Motivational / Inspirational';
    // $updateNicheArr[1947] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[1982] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2008] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2070] = 'Beauty, Cosmetic & Personal Care||Comedy||Food & Beverages';
    // $updateNicheArr[2098] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel & Adventure';
    // $updateNicheArr[2100] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[2102] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel & Adventure';
    // $updateNicheArr[2109] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2127] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2141] = 'Beauty, Cosmetic & Personal Care||Luxury & High-End Lifestyle||Public Figure / Celebrity';
    // $updateNicheArr[2159] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel & Adventure';
    // $updateNicheArr[2171] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Public Figure / Celebrity';
    // $updateNicheArr[2211] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[2233] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design';
    // $updateNicheArr[2264] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Hair Care';
    // $updateNicheArr[2279] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[2304] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[2317] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Luxury & High-End Lifestyle';
    // $updateNicheArr[2323] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Motivational / Inspirational';
    // $updateNicheArr[2325] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[2348] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Funny & Comedy';
    // $updateNicheArr[2366] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2375] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||vlogging';
    // $updateNicheArr[2387] = 'Beauty, Cosmetic & Personal Care||Content Review||Fashion & Lifestyle';
    // $updateNicheArr[2406] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Movie Review';
    // $updateNicheArr[2407] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2408] = 'Beauty, Cosmetic & Personal Care||Food & Beverages||Product Review';
    // $updateNicheArr[2417] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';






// $updateNicheArr[2] = 'Art & Animation, Automobiles||Beauty, Cosmetic & Personal Care||Brand, Engineering & Construction||Entrepreneur, Start-up & Business||Fashion & Lifestyle';

// $updateNicheArr[344] = 'Animals & Pets||Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Digital Creator||DIY, How-To & Design||Fashion & Lifestyle';

// $updateNicheArr[1625] = 'Animals & Pets, Art, DIY & Creativity||Beauty, Cosmetic & Personal Care||Digital Creator||Reactions|| Travel||UGC Creators';

// $updateNicheArr[2058] = 'Beauty, Cosmetic & Personal Care||Comedy||Dancer||Digital Creator||Law & Legal Advisory||Motivational / Inspirational||Parenting & Family||Public Figure / Celebrity';

// $updateNicheArr[138] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand||Cinema, Actors/Actresses||Digital Creator||Fashion & Lifestyle||Food & Beverages||Gadgets & Tech||Travel||Public Figure / Celebrity';

// $updateNicheArr[2062] = 'Automobiles||Beauty, Cosmetic & Personal Care||Dancer||Fashion & Lifestyle||Fitness, Health & Wellness||Food & Beverages||Gadgets & Tech||Home, Living & Interior||Travel';

// $updateNicheArr[217] = 'Animals & Pets, Automobiles||Beauty, Cosmetic & Personal Care||Brand||Digital Creator||Education|| Entrepreneur, Start-up & Business||Fashion & Lifestyle||Food & Beverages||Gadgets & Tech||Pets||Photography|| Travel||Music';

// $updateNicheArr[1387] = 'Beauty, Cosmetic & Personal Care||Content Review||Digital Creator||Education||Fashion & Lifestyle|| Food & Beverages||Gadgets & Tech||Product Review||Other';

// $updateNicheArr[1634] = 'Beauty, Cosmetic & Personal Care||Education & Learning, Fashion & Lifestyle||Luxury & High-End Lifestyle||Parenting||Parenting & Family||Pets||Review & Recommendation Creators||UGC Creators';

// $updateNicheArr[2014] = 'Beauty, Cosmetic & Personal Care||Brand||Cinema, Actors/Actresses||Comedy, Digital Creator||Fashion & Lifestyle||Motivational / Inspirational||Public Figure / Celebrity';

// $updateNicheArr[2262] = 'Beauty, Cosmetic & Personal Care||Comedy, Fashion & Lifestyle||Food & Culinary||Funny & Comedy||Hair Care||Reactions||relatable||Travel';

// $updateNicheArr[1961] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Comedy, Content Review, Digital Creator||Fashion & Lifestyle||Reactions||Review & Recommendation Creators||Roasting';

// $updateNicheArr[2013] = 'Automobiles||Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Digital Creator||Fashion & Lifestyle||Luxury & High-End Lifestyle||Travel||Travel & Adventure||UGC Creators';

// $updateNicheArr[2060] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses, Comedy, Digital Creator||Fashion & Lifestyle||Travel||Travel & Adventure||UGC Creators||Water & Winter Sports';

// $updateNicheArr[2251] = 'Ayurved, Beauty, Cosmetic & Personal Care, Digital Creator||DIY, How-To & Design, Fashion & Lifestyle||Food & Beverages||Food & Culinary||Hair Care||Health||Kitchen / Cooking||Product Review||Remedies|| UGC Creators';







// $updateNicheArr[12] = 'Beauty, Cosmetic & Personal Care||Entrepreneur, Start-up & Business||Finance & Investment||Fitness, Gym & Yoga||Food & Beverages';

// $updateNicheArr[102] = 'Beauty, Cosmetic & Personal Care||Brand||DIY, How-To & Design||Fashion & Lifestyle|| Gadgets & Tech|| Other';

// $updateNicheArr[211] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Fashion & Lifestyle|| Parenting||Travel|| Public Figure / Celebrity';

// $updateNicheArr[1220] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design||Fashion & Lifestyle||Food & Beverages|| Photography||Travel';

// $updateNicheArr[1568] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand||Digital Creator||Fashion & Lifestyle|| Product Review||Music';

// $updateNicheArr[1622] = 'Art, DIY & Creativity||Beauty, Cosmetic & Personal Care||DIY, How-To & Design||Education & Learning|| Fashion & Lifestyle';

// $updateNicheArr[1652] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Food & Beverages||Pets|| Travel||UGC Creators';

// $updateNicheArr[1694] = 'Beauty, Cosmetic & Personal Care||Brand||Business||Entrepreneurship & Finance||Digital Creator||Fashion & Lifestyle||Food & Beverages';

// $updateNicheArr[1752] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Home||Living & Interior|| Product Review||Travel & Adventure';

// $updateNicheArr[1853] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Food & Beverages||Parenting & Family||Product Review||UGC Creators';

// $updateNicheArr[1996] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Food & Culinary||Luxury & 
// High-End Lifestyle||Travel||Travel & Adventure';

// $updateNicheArr[2192] = 'Beauty, Cosmetic & Personal Care||Content Review||Digital Creator||Fashion & Lifestyle||Food & Beverages||Product Review||UGC Creators';

// $updateNicheArr[2232] = 'Beauty, Cosmetic & Personal Care||Content Review||Entertainment & Pop Culture||Fashion & Lifestyle|| Feminism / Women Empowerment||Fitness||Health & Wellness';

// $updateNicheArr[2246] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Couple content||Fashion & Lifestyle|| Travel||vlogging';

// $updateNicheArr[2343] = 'Art, DIY & Creativity||Beauty, Cosmetic & Personal Care||Couple content||Entrepreneur, Start-up & Business||Fashion & Lifestyle';

// $updateNicheArr[2346] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle|| Fitness, Health & Wellness||Home||Living & Interior||Real Estate';

// $updateNicheArr[16] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Digital Creator||Fashion & Lifestyle|| Gadgets & Tech';

// $updateNicheArr[64] = 'Beauty, Cosmetic & Personal Care||Brand||Digital Creator||Engineering & Construction||Fashion & Lifestyle||Travel';

// $updateNicheArr[339] = 'Beauty, Cosmetic & Personal Care||Brand||Education||Fashion & Lifestyle||Parenting||Motivational / Inspirational';

// $updateNicheArr[1290] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand||Cinema, Actors/Actresses||Fashion & Lifestyle';

// $updateNicheArr[1296] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Education, Fashion & Lifestyle||Finance & Investment||Motivational / Inspirational';

// $updateNicheArr[1309] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Fashion & Lifestyle||Travel||Other';

// $updateNicheArr[1348] = 'AI generated Content||Animals & Pets||Art & Animation||Automobiles||Beauty, Cosmetic & Personal Care||Dancer';

// $updateNicheArr[1483] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Dancer||Digital Creator||Fashion & Lifestyle';

// $updateNicheArr[1543] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Food & Beverages||Parenting|| Other';

// $updateNicheArr[1569] = 'Automobiles||Beauty, Cosmetic & Personal Care||Brand||Content Review||Digital Creator||Fashion & Lifestyle';

// $updateNicheArr[1750] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Product Review||Review & Recommendation Creators||UGC Creators';

// $updateNicheArr[1753] = 'Astrology||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Law & Legal Advisory||UGC Creators';

// $updateNicheArr[1865] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle||Fitness||Health & Wellness||Food & Culinary';

// $updateNicheArr[1921] = 'Beauty, Cosmetic & Personal Care||Comedy||Fashion & Lifestyle||Food & Beverages||Travel||UGC Creators';

// $updateNicheArr[1966] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Gadgets & Tech||Home||Living & Interior||UGC Creators';

// $updateNicheArr[2005] = 'Beauty, Cosmetic & Personal Care||Entrepreneur, Start-up & Business||Fashion & Lifestyle||Fitness, Health & Wellness';

// $updateNicheArr[2158] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design||Fashion & Lifestyle||Home||Living & Interior';

// $updateNicheArr[2176] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Comedy||Funny & Comedy||relatable';

// $updateNicheArr[2184] = 'Beauty, Cosmetic & Personal Care||Brand||Content Review||Digital Creator||Education||Fashion & Lifestyle';







    // $updateNicheArr[72] = 'Art & Animation||Beauty, Cosmetic & Personal Care||Brand||Digital Creator||DIY, How-To & Design||Education|| Entrepreneur, Start-up & Business||Fashion & Lifestyle||Food & Beverages||Gadgets & Tech||Travel';

    // $updateNicheArr[87] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Music';
    // $updateNicheArr[103] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Finance & Investment||Gadgets & Tech';
    // $updateNicheArr[130] = 'Beauty, Cosmetic & Personal Care||Brand||Digital Creator||Fashion & Lifestyle';
    // $updateNicheArr[133] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[149] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fitness, Gym & Yoga';
    // $updateNicheArr[173] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Travel';
    // $updateNicheArr[246] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Travel';
    // $updateNicheArr[248] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Parenting';
    // $updateNicheArr[271] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[362] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Travel';
    // $updateNicheArr[365] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[1223] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1226] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[1237] = 'Beauty, Cosmetic & Personal Care||Brand||Fashion & Lifestyle||Parenting';
    // $updateNicheArr[1281] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Photography||Travel';
    // $updateNicheArr[1372] = 'Beauty, Cosmetic & Personal Care||Brand||Dancer||Fashion & Lifestyle';
    // $updateNicheArr[1479] = 'Beauty, Cosmetic & Personal Care||Brand||Food & Beverages||Travel';
    // $updateNicheArr[1506] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Gadgets & Tech||Travel';
    // $updateNicheArr[1511] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Product Review||Travel';
    // $updateNicheArr[1601] = 'Beauty, Cosmetic & Personal Care||Cinema, Actors/Actresses||Fashion & Lifestyle';
    // $updateNicheArr[1628] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Home||Living & Interior';
    // $updateNicheArr[1637] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Fitness, Health & Wellness';
    // $updateNicheArr[1669] = 'Beauty, Cosmetic & Personal Care||Entertainment & Pop Culture||Fashion & Lifestyle||Other';
    // $updateNicheArr[1681] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Travel';
    // $updateNicheArr[1784] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Travel';
    // $updateNicheArr[1813] = 'Beauty, Cosmetic & Personal Care||DIY, How-To & Design||Fashion & Lifestyle';
    // $updateNicheArr[1884] = 'AI generated Content||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||UGC Creators';
    // $updateNicheArr[1907] = 'Beauty, Cosmetic & Personal Care||Luxury & High-End Lifestyle||Parenting||Travel';
    // $updateNicheArr[1912] = 'Beauty, Cosmetic & Personal Care||Comedy||Entertainment & Pop Culture||Fashion & Lifestyle';
    // $updateNicheArr[1951] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||UGC Creators';
    // $updateNicheArr[2003] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Culinary||UGC Creators';
    // $updateNicheArr[2004] = 'Beauty, Cosmetic & Personal Care||Dancer||Fashion & Lifestyle||Food & Beverages';
    // $updateNicheArr[2038] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2161] = 'Beauty, Cosmetic & Personal Care||Education & Learning||Fashion & Lifestyle||Travel';
    // $updateNicheArr[2168] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||UGC Creators';
    // $updateNicheArr[2183] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Travel & Adventure';
    // $updateNicheArr[2221] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Travel & Adventure';
    // $updateNicheArr[2230] = 'Beauty, Cosmetic & Personal Care||Digital Creator||Education||Fashion & Lifestyle';
    // $updateNicheArr[2329] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Gadgets & Tech||UGC Creators';
    // $updateNicheArr[2337] = 'Beauty, Cosmetic & Personal Care||Home||Living & Interior||Kitchen / Cooking';
    // $updateNicheArr[2338] = 'Animals & Pets||Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Gadgets & Tech';
    // $updateNicheArr[2341] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Hair Care||UGC Creators';
    // $updateNicheArr[2344] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Food & Beverages||Travel';
    // $updateNicheArr[2395] = 'Beauty, Cosmetic & Personal Care||Fashion & Lifestyle||Home||Living & Interior';








        print_r($updateNicheArr);
foreach($updateNicheArr as $id=>$niche){
    print_r($id.'=>'.$niche);
        $users = DB::table('influencers')
        ->where('id',$id)
        ->update(['niche'=>$niche]);
        // exit();
}


    }


}







