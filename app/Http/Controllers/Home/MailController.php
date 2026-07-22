<?php

namespace App\Http\Controllers\Home;

use App\Models\Influencer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Models\influencer_entry;
use App\Models\InfluencerEntrySendMail;
require_once app_path('Helpers/UserActivity.php');
use Illuminate\Support\Facades\Mail;
use App\Mail\CronMailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;



class MailController extends Controller
{
	public function mailSend()
	{

		// $this->temporarySendMail();
		$this->InfluencerEntrySendMail();

		// Log::info('Mail function off');
		exit('one');

		$limit = 80;
		$tempNum = 16;
		$mailUser = [];
		// $mailUser = influencer_entry::query()
		// 	->select('id','name', 'email')
		// 	->whereNotNull('email')
		// 	->where('email', '!=', '')
		// 	->where('is_valid_email', 1)

		// 	// ->where(function ($q) {
		// 	// 	$q->where('is_valid_email', 1)
		// 	// 		->orWhereNull('is_valid_email');
		// 	// })
		// 	->where('form_submited', 0)
		// 	->where('mail_send', $tempNum)
		// 	->limit($limit)
		// 	->orderBy('id', 'asc')
		// 	->get();

		$limit = 80;
		$tempNum = 9;
		$mailUser2=[];
		// $mailUser2 = influencer_entry::query()
		// 	->select('id','name', 'email')
		// 	->whereNotNull('email')
		// 	->where('email', '!=', '')
		// 	// ->whereNull('is_valid_email')
		// 	->where('is_valid_email', 1)
		// 	->where('form_submited', 0)
		// 	->where('mail_send', $tempNum)
		// 	->limit($limit)
		// 	->orderBy('id', 'asc')
		// 	->get();

		$limit = 200;
		$tempNum = 2;
		$mailUser2=[];
		$mailUser2 = influencer_entry::query()
			->select('id','name', 'email')
			->whereNotNull('email')
			->where('email', '!=', '')
			->where('email', 'not like', '%dummy%')
			// ->whereNull('is_valid_email')
			->whereNull('is_valid_email')
			->where('form_submited', 0)
			// ->where('mail_send', $tempNum)
			// ->where('created_at','like', '%2026-05-29%')
			->limit($limit)
			->orderBy('id', 'desc')
			->get();

        // echo '<pre>';
        // print_r($mailUser2);


		$mailUser = $mailUser2->merge($mailUser);

		Log::info('====================================');
		Log::info('======Mail function called at:======');
		Log::info('====================================');

		$subject = 'Creators Wanted: Exciting Paid Campaigns';

		// echo '<pre>';
		// print_r($mailUser2);


		// $this->testMailSend($subject);

		// $email = "vishalsingh@rglabs.net";
		// // $email = "contact.traderspot@gmail.com";
		// // $email = "forward.influencerhai@gmail.com";
		// $username = explode('@',$email);
		// Mail::send('admin.emails.cronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($email, $subject){
		// $message
		// 		// ->to(config('mail.from.address'))
		// 		->bcc(strtolower(str_replace(' ', '', trim($email))))
		// 		->subject($subject)
		// 		->from(config('mail.from.address'));
		// });
		// Log::info('Mail function called at: '.$email);
		// exit('Jai shree ram');

		// echo '<pre>';
		// print_r($mailUser);
		// exit('done');

		foreach ($mailUser as $user) {

			// $username = strstr($user->email, '@', true) ?? 'Influencer';
			$username = explode('@', $user->email);
			$email = strtolower(trim($user->email));

			try {
				// 2️⃣ Hit MSG91 Email Validation API
				$response = Http::withHeaders([
					'accept'   => 'application/json',
					// 'authkey'  => env('MSG91_AUTH_KEY'),
					'authkey'  => '390089AVVOIGW069689543P1',
					'Content-Type' => 'application/json',
				])->post('https://control.msg91.com/api/v5/email/validate', [
					'email' => $email,
				]);

				if (!$response->successful()) {
					Log::error('MSG91 API failed', [
						'email' => $email,
						'response' => $response->body()
					]);
					influencer_entry::where('id', $user['id'])->update([
						'is_valid_email'    => 0, // not valid email
						// 'mail_send'    => DB::raw('mail_send + 1'),
						'mail_send'    => 0,
						'mailing_date' => now(),
					]);

					continue;
				}

				$data = $response->json();
				$isDeliverable = $data['data']['summary']['deliverable'] ?? 0;
				$reason = $data['data']['result']['reason'] ?? '';

				if ($isDeliverable != 1 && $reason != 'ACCEPTED_EMAIL') {
					Log::warning('Invalid email skipped', [
						'user_id' => $user->id,
						'email' => $email
					]);
					influencer_entry::where('id', $user['id'])->update([
						'is_valid_email'    => 0, // not valid email
						// 'mail_send'    => DB::raw('mail_send + 1'),
						'mail_send'    => 0,
						'mailing_date' => now(),
					]);

					continue;
				}

				$username = explode('@',$email);
				Mail::send('admin.emails.cronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($user, $subject) {
					$message
						// ->to(config('mail.from.address'))
						->bcc(strtolower(str_replace(' ', '', trim($user['email']))))
						->subject($subject)
						// ->from(config('mail.from.address'), config('mail.from.name'));
						->from(config('mail.from.address'));
				});
				Log::info('Email send : ', [
					'user_id' => $user['id'],
					'email' => $email
				]);

				influencer_entry::where('email', $user['email'])->update([
					'is_valid_email'    => 1,  // valid email
					'mail_send'    => DB::raw('mail_send + 1'),
					'mailing_date' => now(),
				]);
				// Log::warning('Email updated : ', [
				// 	'user_id' => $user['id'],
				// 	'email' => $email
				// ]);

				// dd('hello');
				Log::info('Mail updated successfully to:', [
					'user_id' => $user['id'],
					'email' => $user['email'],
				]);
			} catch (\Exception $e) {

				Log::error('Mail cron exception', [
					'user_id' => $user->id,
					'email' => $email,
					'error' => $e->getMessage()
				]);

				continue;
			}
		}
	}

	public function InfluencerEntrySendMail(){
		Log::info('=======================================================');
		Log::info('======InfluencerEntrySendMail function called at:======');
		Log::info('=======================================================');
		$limit = 200;
		$tempNum = 1;
		$mailUser = influencer_entry::query()
			->select('id','name', 'email')
			// ->where('mail_send', $tempNum)
			->where('is_valid_email',1)
			->where('form_submited',0)
			->whereNotIn(DB::raw('DATE(mailing_date)'), [
			    '2026-07-14',
			    '2026-07-15',
			    '2026-07-16',
			    '2026-07-17',
			    '2026-07-18',
			    '2026-07-19',
			    '2026-07-20',
			])
			->limit($limit)
			->orderBy('id', 'desc')
			->get();


		$subject = 'Get Discovered by Top Brands | Complete Your InfluencerHai Creator Profile';

		// // $email = "vishalsingh@rglabs.net";
		// // $email = "contact.traderspot@gmail.com";
		// $email = "influencerhai@gmail.com";
		// // $email = "forward.influencerhai@gmail.com";
		// $username = explode('@',$email);
		// Mail::send('admin.emails.cronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($email, $subject){
		// $message
		// 		// ->to(config('mail.from.address'))
		// 		->bcc(strtolower(str_replace(' ', '', trim($email))))
		// 		->subject($subject)
		// 		->from(config('mail.from.address'),config('mail.from.name'));
		// });
		// Log::info('Mail function called at: '.$email);
		// exit('Jai shree ram');


		foreach ($mailUser as $user) {
				$username = explode('@',$user['email']);
				Mail::send('admin.emails.cronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($user, $subject) {
					$message
						// ->to(config('mail.from.address'))
						->bcc(strtolower(str_replace(' ', '', trim($user['email']))))
						->subject($subject)
						// ->from(config('mail.from.address'), config('mail.from.name'));
						->from(config('mail.from.address'), 'Influencerhai.com');
				});
				Log::info('Email send : ', [
					'user_id' => $user['id'],
					'email' => $user['email']
				]);

				influencer_entry::where('email', $user['email'])->update([
					'mail_send'    => DB::raw('mail_send + 1'),
					'mailing_date' => now(),
				]);

				// InfluencerEntrySendMail::where('email', $user['email'])->update([
				// 	'mail_send'    => 1,
				// 	'mail_send_date' => now(),
				// ]);
				Log::warning('Email updated : ', [
					'user_id' => $user['id'],
					'email' => $user['email']
				]);

				// dd('hello');
				Log::info('Mail updated successfully to:', [
					'user_id' => $user['id'],
					'email' => $user['email'],
				]);
		}
	}

	private function temporarySendMail(){
		Log::info('=======================================================');
		Log::info('========= temporarySendMail function called at:========');
		Log::info('=======================================================');
		// $limit = 100;

$emails = "";
// $emails = "katula.tarun123@gmail.com, arbazshibikhan@gmail.com, kapilsoni981999@gmail.com, officialsona@hotmail.com, Teammannatgoel@gmail.com, vnbboy54@gmail.com, chr1234@ymail.com, sweetnidhi27@gmail.com, dilsefoodie@gmail.com, kingofbollywood7786@gmail.com, teamrichamehta@gmail.com, sukritkohli2004@gmail.com, sidharathkapila89@gmail.com, dragskinandhairsolutions@gmail.com, pro.mosaudofficial@gmail.com, verma5710@gmail.com, contact.ajaysingh03@gmail.com, ersonalgupta11@gmail.com, vanshfitness25@gmail.com, sunnyhairport@gmail.com, info.anujrehanmusic@gmail.com, reenu.thakur.2024@gmail.com, ramneek13@gmail.com, hello@yogawithumang.com, officialsheenakaurmakeovers@gmail.com, santoor@digiptic.com, hello@aleenarais.com, oldsuitcasee@gmail.com, aryankatoch003@gmail.com, Kanishka.work03@gmail.com, healthaapkioff@gmail.com, info@webpulseindia.com, info@aarzookhurana.com, mohitchauhanmusic@gmail.com, noor.celetreat20@gmail.com, Ashughaiscience@gmail.com, prabhjot24by7@gmail.com, yokesh.doc@gmail.com, mihirbuisness@gmail.com, sanrisshlovers@gmail.com, jatinpratap98@yahoo.com, ramneek13@gmail.com, khanmonis31@gmail.com, bizzforsagar@gmail.com, workwithabeeyash@gmail.com, shivamprison94@gmail.com, aaditya.shukla@clout.pocketaces.in, Bhaiyaji@afour.in, Harshporwal18155@gmail.com, flyingbeast320@gmail.com, bakshiindeep@gmail.com, mr.akakkar@gmail.com, cricketwithkaif11@gmail.com, Vatsprem876@gmail.com, rajansanatanibusiness@gmail.com, business@technologygyan.in, mboradelhi@gmail.com, teamabhishekd91@gmail.com, shobhaji1986.care@gmail.com, ashi.khanna@clout.pocketaces.in, inquiries.aryanpreet@gmail.com, skillguidence@gmail.com, geena@itscrown.com, bohogirlthat@gmail.com, barkhatiwari.biz@gmail.com, nr27.enquiries@gmail.com, businessabhishek15@gmail.com, sangramsinghofficial@gmail.com, info@sproutstudios.in, collab@badabusiness.com, sameerkhan93196256@gmail.com, sauravsoniofficial07@gmail.com, business@isakhan.in, sarcaaster@gmail.com, ramshasultanwork@gmail.com, astro.sakshithakur1@gmail.com, daminichauhan989@gmail.com, anjaliverma.media+ig1@gmail.com, business@nitibhakaul.in, workwithpankit@gmail.com, Business.createwithsid@gmail.com, infojasleenwork@gmail.com, hruclive@gmail.com, mdumarali086@gmail.com, sejalkaur41@gmail.com, sk398499@gmail.com, smgadgetsvlogie@gmail.com, prateek.kwatra26@gmail.com, charukandhari1111@gmail.com, Contactme.ishayadav@gmail.com, rushnanoor88@gmail.com, meenaram97262@gmail.com, ohaideransari@gmail.com, AnkurJatuskarann@gmail.com, ayushsharma7646708@gmail.com, aloksinghgymnastic@gmail.com, Neha.mishra104@gmail.com, contact@dhruvrathee.com, ks147971@gmail.com, taniiiteam@gmail.com, fizavlogs15@gmail.com, querieswithkiran@gmail.com, shannomauryaofficial@gmail.com, rajasahini040@gmail.com, partnerships@mentalaspect.net, info@sachkhandnanakdham.com, cosmosboii00@gmail.com, jhaisshu@gmail.com, shalinisharmamani@gmail.com, bakkubadmash@gmail.com, ali.talkz.1976@gmail.com, vampireshalini1@gmail.com, gstprank27@gmail.com, gulzaarchhaniwalateam@gmail.com, Sanjayroy131.srp@gmail.com, talkwithabhishekthakur@gmail.com, animespotlight.in@gmail.com, traffymediaagency@gmail.com";
	
// $emails = "choudhurypriyanshu94@gmail.com,anshulpandey2007@gmail.com,acchevichaar@gmail.com,sowmyaramesh55@gmail.com,madhuri.song@gmail.com,katula.tarun123@gmail.com,tollytime.greymind43@gmail.com,mrpandeyshorts@gmail.com,online@madhyamam.com,bussniesswithshweta@gmail.com,teleteshan@gmail.com,officialtechnovaibhav@gmail.com,saapatturamanfoodproducts@gmail.com,krishnarathore.business@gmail.com,collabxariah@gmail.com,dasrajlaxmi232@gmail.com,anudubeyofficial040@gmail.com,travellermunda01@gmail.com,Collaboration@beautiful-you.in,arvindgilla731@gmail.com,rahul.makin@creatorsclout.com,neeluneelamofficial@gmail.com,triptiskitchen1@gmail.com,parvathynair0005@gmail.com,arihantmehta708@gmail.com,drtechbosss@gmail.com,hello@awesomeitv.com,vaibhavarora.ig@gmail.com,support@inscript.me,karansingh58200@gmail.com,tru4rnd@gmail.com,collabwithonima@gmail.com,teamawaaztalks@gmail.com,kapilsoni981999@gmail.com,teamtrishaa@gmail.com,viralharyanatv@gmail.com,aabhapaulofficial@gmail.com,afreen@belit.in,chr1234@ymail.com,farahsiddiqui29@gmail.com,devamusiccofficial78@gmail.com,dilkepass04@gmail.com,rehaan.roy@clout.pocketaces.in,aanal@xtra.media,amiransarisipri786@gmail.com,prosenjit@prosenjit.in,krithikuttathil7@gmail.com,nagendrasinghchauhan38@gmail.com,business.mayankrehani@gmail.com,gangoppo1@gmail.com,Teammannatgoel@gmail.com,yogaurmi@gmail.com,artistkhushi87@gmail.com,chatthavandana@gmail.com,pratikshaprajapati2511@gmail.com,GourabTapadar@uniquehypemedia.com,priakataariapuri@hotmail.com,anishlucky333@gmail.com,Armanhasan7352@gmail.com,hastu@bluboxtalents.com,fbultra@ultraindia.com,rohitgargiglas@gmail.com,missanupam@gmail.com,harbolaritik@gmail.com,gangoppo1@gmail.com,ambika@iplix.in,business@manubajaj.in,lagnipanchal@x.cloutflow.com,info@offperiod.in,rahulsinghchauhan009@gmail.com,ashirbadphotography@gmail.com,sahil.31choudhary@gmail.com,ibadurahman@gmail.com,nehasarora@zohomail.in,mdmobarul@gmail.com,djsaazii@gmail.com,yashraj.inquiries@gmail.com,sarhanasajida786@gmail.com,sarathysnp1998@gmail.com,aktfood@gmail.com,akshayakshaykharodia3@gmail.com,mukeshjoliya7600@gmail.com,kumari66moni@gmail.com,prakashanimalwelfaretrust@gmail.com,riyariyakishanchandani78@gmail.com,bindu@monk-e.in,ishansakshi1@gmail.com,classsyvogue@gmail.com,piyushrathore412@gmail.com,advocateabidkht@gmail.com,thetwoinoneguy@gmail.com,mindhackerxtiger@gmail.com,parul@cookwithparul.com,payel.ag.2012@gmail.com,contact.ajaysingh03@gmail.com,nationalhighwayupdates@gmail.com,ekta@dwapar.com,shahzain.creator@gmail.com,nishi.k64@gmail.com,aakankshagulati06@gmail.com,tyagtyagikuldeep8@gmail.com,Ssndp5.8@gmail.com,mishra.ankit1310@gmail.com,hindi@oneindia.co.in,teamrichamehta@gmail.com,vhsservices13@gmail.com,balabhargavibhanu1998@gmail.com,sauryato2@gmail.com,connect@dikshaarora.com,foodunlockteam@gmail.com,puriarti88@yahoo.com,sauryato2@gmail.com,nickylobo1@gmail.com,jagmeetbhullar26127@gmail.com,adilkhanteam@gmail.com,gayatriyadav2794@gmail.com,islok.sep12@gmail.com,eshadas458@gmail.com,shiv7aug2000@gmail.com,collaboration1093@gmail.com,sweetstitches.76@gmail.com,aaryavora.team@gmail.com,vims1010aug@gmail.com,hello@yogawithumang.com,k9medianews@gmail.com,aruna.mucherla@oml.in,neethu3102@gmail.com,darshana.bulchandani@gmail.com,contactfoodfatafat@gmail.com,iamharrydutt@gmail.com,pro.mosaudofficial@gmail.com,info@kabaddi365.com,vaishusundar1231@gmail.com,modigirimg@gmail.com,kuldeepy0907@gmail.com,johny2012.2580@gmail.com,collaborations.drjaimadaan@gmail.com,firozalikgn786@gmail.com,nitya7hegde@gmail.com,ansaarkhan0704@gmail.com,swatitiwari211114@gmail.com,archanaji0505@gmail.com,renuka.sannake@tmtalentmanagement.com,shubharaksha@gmail.com,connect@getsetfit.co,maheshupadhyaya58@gmail.com,SimiChahalBusiness@gmail.com,neerusaini.media@gmail.com,agarnishbowl@gmail.com,hyderabadmirchiofficial@gmail.com,pmr786000@gmail.com,ambikashettyskitchen@gmail.com,shillpa.singh@gmail.com,contact@asiannewshub.com,connect@arunavijay.com,shanikakhurmi@bluboxtalents.com,legalbaba15@gmail.com,Theujjwalsaini1@gmail.com,sidharathkapila89@gmail.com,akashtanwar1300@gmail.com,nehabaggateam@gmail.com,montyvlogs12@gmail.com,abhijithvaw@gmail.com,dirtymindsofficialpage@gmail.com,aaryankelvin@brandzup.media,rumiroy2020@gmail.com,dragskinandhairsolutions@gmail.com,pettoosingh2020@gmail.com,flavoursbymounika@gmail.com,sreerajksforu@gmail.com,theenergyhub1@gmail.com,samvaadnews9630@gmail.com,Tristan.tube@yahoo.com,ppgfilmscontact@gmail.com,mytips2514@gmail.com,sc440107@gmail.com,piyusha23@gmail.com,makworldchannel@gmail.com,sangramchougulebeast@gmail.com,contact@cinemapettai.com,kishangautam264@gmail.com,contactpsychside@gmail.com,rugeesinstagram@gmail.com,gajendraajmera.rj21@gmail.com,pranutanbahl@gmail.com,jannyofficialorigien@gmail.com,Info.wish6@gmail.com,info@onewshindi.com,deepti.tuli30@gmail.com,confusedaatmaofficial@gmail.com,sinha.anjuri@gmail.com,jassdesignerboutiquesamrala@gmail.com,mallobikabanerjii@gmail.com,ishaaashishmittal@gmail.com,swaggersharmashots@gmail.com,stylishchorarajat@gmail.com,itsanjum398@gmail.com,meetridergirl@gmail.com,rashidsarfaraz786@gmail.com,amanbhadouria0002@gmail.com,rahatindoripost@gmail.com,businesswithharshk@gmail.com,teamvardhan@gmail.com,reemapandit@gmail.com,teampujasahaofficial@gmail.com,collabwithnischayralhan@gmail.com,drcuterus@gmail.com,princessesrose.gp@gmail.com,ishudhiman2604@gmail.com,chauhansantosh21091@gmail.com,mrroshan1032@gmail.com,vipevent999@gmail.com,riyakanthaliya@icloud.com,krishnaforeverflp@gmail.com,najiranoushadnajira@gmail.com,officialsuccesspointt@gmail.com,ashtsiddhijyotish11@gmail.com,simarankaur14@gmail.com,rahulvishwa@live.in,enquiries.nakshathra@gmail.com,tnplsurat@gmail.com,teambanij29@gmail.com,houme.spaces@gmail.com,astrokeshavpanditt@gmail.com,st.mt.teresa@gmail.com,inayattsharma@gmail.com,rajbarman.office@gmail.com,krittika.sharma@weraisemedia.in,sikhleindia@gmail.com,urmiurmighosh4832@gmail.com,jaipuraalee@gmail.com,architajoshi1982@gmail.com,sarkarvai440@gmail.com,abhisheksharma2944@gmail.com,reenamaangat@gmail.com,sadiaitis@gmail.com,pettoosingh2020@gmail.com,garvitbabbar04@gmail.com,subhisharma100@gmail.com,avipreetbindraoberoi@gmail.com,sanskritkauday@gmail.com,ads.thozhilmunaivor@gmail.com,mahipalb181@gmail.com,teamrahuljain@gmail.com,jokeskingofficial@gmail.com,dillifoodies@gmail.com,bhagyashree23@gmail.com,yogafitmohit1243@gmail.com,rakesh.photopedia@gmail.com,gia.manek@gmail.com,wemalayalimedia@gmail.com,verma5710@gmail.com,flyingswanworld@gmail.com,dilsefoodie@gmail.com,gaonwalastudioz@gmail.com,sunithasmehandiart22@gmail.com,bollywoodpublicfigures@gmail.com,mrugau@gmail.com,alam0312345@gmail.com,thearchanagupta1@gmail.com,challengemenmohit@gmail.com,excelhacks1010@gmail.com,hirayogiwellness@gmail.com,teamsudharani@gmail.com,streetfoodkerala@gmail.com,santwindercollabs@gmail.com,teamdeepaskitchentadka@gmail.com,thakurmobail55@gmail.com,khanabdul0267d@gmail.com,shrishti.munka2jan@gmail.com,rambilashdeewanaroshani@gmail.com,Teamdrishtiigarewal@gmail.com,sukritkohli2004@gmail.com,vikramkaushik656@gmail.com,varshafood2020@gmail.com,collabwithkushal@gmail.com,nandys20@gmail.com,funnyfactoryoffl@gmail.com,dinoj4325@gmail.com,akyentertainment@gmail.com,chocoboychetan007@gmail.com,wasilraza405@gmail.com,r.gandhi@niolytalentagency.com,dalusaini7@gmail.com,kuldeepyadavv2311@gmail.com,ashirbadstudio1@gmail.com,officialnanditaswetha@gmail.com,gangoppo1@gmail.com,rumman@socioinfluencer.com,selfdensewithbs@gmail.com,ersonalgupta11@gmail.com,imazharali007@gmail.com,adityaluckypandey123@gmail.com,vanshfitness25@gmail.com,ankitasinghcollaboration@gmail.com,hello@coachsapna.com,ajat38778@gmail.com,oliviasalonofficial@gmail.com,diyaycrafts@gmail.com,reenu.thakur.2024@gmail.com,shareenjawed7631@gmail.com,singhlions@gmail.com,collabwithshikha@gmail.com,drashtibusiness0@gmail.com,viralkolkata3@gmail.com,sharirikshiksha0000007@gmail.com,samirafashionmumbai@gmail.com,arunimasaha522@gmail.com,luckybarrot@gmail.com,support336699@gmail.com,iaksharagowda@gmail.com,mdnafis2010@gmail.com,anu_wonders@yahoo.com,anamika2525@gmail.com,querytofaheem@gmail.com,sakshma37@gmail.com,sstvpublic@gmail.com,deveshkumarr001@gmail.com,arjunsinghz6352@gmail.com,foodieincarnate@gmail.com,varinderchawla3333@gmail.com,yashikaaannand1@gmail.com,wrtshyamkumar@gmail.com,info.jazzahmed@gmail.com,turantjunction@gmail.com,sannavanitasuri@gmail.com,prashantboddh8469@gmail.com,kabitaskitchen@gmail.com,askbhaviofficial@gmail.com,vanlifewithravi@gmail.com,barasat07@gmail.com,oldsuitcasee@gmail.com,aastha.query@gmail.com,bollypics44@gmail.com,jainul4444@gmail.com,maheshp2450@gmail.com,raj.anadkat27@gmail.com,mithunkallingapuram@gmail.com,arpitgupta11@gmail.com,tastystreetfood@yahoo.com,bhanusriteam@gmail.com,samadkitchen@gmail.com,twiinkleshaarmaa@gmail.com,digitalpunjablive@gmail.com,enquiries.jananiashokkumar@gmail.com,debrajdas1305@gmail.com,officialshakti@gmail.com,work@abcstudios.world,shipragoyalofficial@gmail.com,hnews.in0@gmail.com,shradhasalla@gmail.com,rezwan.skrr@gmail.com,tiwari.ayush52@gmail.com,jyotishetsandi@gmail.com,daxpalthana@gmail.com,moulivlogs@gmail.com,abhiaesthetic@gmail.com,info.anujrehanmusic@gmail.com,sunnyhairport@gmail.com,indianoceanpromotions@gmail.com,chefmasaroor@gmail.com,reshu@mintsrecipes.com,contact@deepjandu.com,ayushkhan5251111@gmail.com,info@eramsentertainment.com,rk0102386@gmail.com,enquiryteam01@gmail.com,studywithmeekta@gmail.com,Harshporwal18155@gmail.com,captainsumit556@gmail.com,mohitchauhanmusic@gmail.com,haarshitraai025143@gmail.com,ather.iica@gmail.com,kppb03216@gmail.com,captainzoya773@gmail.com,teampoojabanerjii@gmail.com,Kanishka.work03@gmail.com,collabwithsayak@gmail.com,Shweta@zenithdancetroupe.in,hangla.hneshel@gmail.com,Nitinagrawal91962@gmail.com,tbnpmedia@gmail.com,raginicelebs@gmail.com,book@shraeykhanna.com,Ashughaiscience@gmail.com,rajarajadancer66@gmail.com,rs_sandhu18@yahoo.co.in,pranikpranikadhakshu@gmail.com,appointment@shilpaarorand.com,zingyzestblogs@gmail.com,care.signaturestudios@gmail.com,malhotramalvi@gmail.com";

// $emails = "iswaryamohan3@gmail.com,aarushidutta47@gmail.com,middlestumpcricketmsc@gmail.com,dimpubaruah77@gmail.com,jjcommunicationmanishjain9463@gmail.com,teamvarunmayya@gmail.com,newznow1@gmail.com,tripathipurvi18@gmail.com,natkhatgang@gmail.com,lekhaprajapati1@gmail.com,sheru151998@gmail.com,arvindkfit11@gmail.com,brajmohanmeena274@gmail.com,helpbycop7060@gmail.com,contact@mallutraveler.com,ramneek13@gmail.com,mrsuman535@gmail.com,sumerpardeshi18@gmail.com,shiva.anjana.18@gmail.com,aashvi@the-median.com,poonamyt2@gmail.com,dushyant@hippocreators.com,teamheenagehani@gmail.com,ophudla@gmail.com,aishapromotions667@gmail.com,neelsari.shop@gmail.com,teamsameermark69@gmail.com,rim20jaiswal@gmail.com,syedakrama786@gamil.com,zoyah0786@gmail.com,devilal.789165@gmail.com,teamdigangana@gmail.com,Dhananjairai7788@gmail.com,dabbooratnanistudio@gmail.com,m.s.sriveeth@gmail.com,priyamsaraswat@gmail.com,sakshistusiosltd@gmail.com,anjaliyadavinstaqueen@gmail.com,ankita.chhetri@clout.pocketaces.in,gippy50@gmail.com,udtyagifitness@gmail.com,sanayapithawalla93@yahoo.com,joshbharatnews@gmail.com,ritzzchauhan777@gmail.com,creatormetatiana@gmail.com,officialmeghabhunia@gmail.com,schnmalik6055@gmail.com,work.harora@gmail.com,Ayushyadav820@gmail.com,jugvoice3@gmail.com,cltaryan81@gmaiI.com,theprcpatidar@gmail.com,thelegalguruofficial@gmail.com,akrt8416@gmail.com,ishabiswas909@gmail.com,roysumi857@gmail.com,officialsheenakaurmakeovers@gmail.com,amit@arentertainments.in,nehachowdaryendluri@gmail.com,foodiegreat9@gmail.com,er.alokshukla@gmail.com,rohitnishad6388230945@gmail.com,surkhabtvnews@gmail.com,suldipkumarray@gmail.com,Hinsbpictures@gmail.com,ranichatterjeeentertainment@gmail.com,archan111197@gmail.com,viratg77@gmail.com,Vikram.bagri46@gmail.com,meghnasfoodmagic@gmail.com,roshninandiofficial@gmail.com,Krishna@spottlighttsocial.in,bbhvikascollab@gmail.com,yogahealth20@gmail.com,contact@financewithharish.com,streetfoddie@gmail.com,laakshipathak.work@gmail.com,saurabh.ghadge@clout.pocketaces.in,amrik35336@gmail.com,dhillonavtar100@gmail.com,mekhladasguptaofficial@gmail.com,jagaratiboss19@gmail.com,shilpakhatwaniofficial@gmail.com,uma702928@gmail.com,welcomefromteamjrbrothers@gmail.com,kapiljaink3@gmail.com,sukhram7230a@gmail.com,bruisedpassports@gmail.com,rondarouseyplanetbusiness@gmail.com,hello@cowsblike.com,ujagarmedia@gmail.com,utreja.gunjan@gmail.com,karanvir_sharma@hotmail.com,preetlopon198@gmail.com,sonal.devraj@clout.pocketaces.in,hansika@hcmedia.in,Prarabdhwork24@gmail.com,hlvintercollege@gmail.com,mrinalisonline@gmail.com,yadavvivek390@gmail.com,anita881966@gmail.com,nazarbattusocial@gmail.com,Divya@pranimedia.com,dineshp88552@gmail.com,cricketwithkaif11@gmail.com,supriyachavanofficial7@gmail.com,mofizurrahmangalaxy@gmail.com,pranavi@thelimelightmedia.com,dharmveerj82@gmail.com,harshita@spottlighttsocial.in,me@vinayhari.com,pandorisukhajohal@gmail.com,sumitsaxena37522@gmail.com,sunitakumariujp01@gmail.com,hello@aleenarais.com,neha@digiwhistle.com,pshuklapanipat@gmail.com,mdwasimansari720988@gmail.com,management.aditisharma@gmail.com,seemarajraj721@gmail.com,fitkhurana01@gmail.com,souravredmiy1@gmail.com,dhanraajajewels@gmail.com,teamridhidogra@gmail.com,dheerajrajput576@gmail.com,raginidwivediwork@gmail.com,contact@arijitofficial.in,bhamaa5rekhitha@gmail.com,rdx46602@gmail.com,jkgym009@gmail.com,parveenkhatri0786@gmail.com,om.insta24@gmail.com,banglahuntbrandstudio@gmail.com,alisha@bluboxtalents.com,mamuchaudhary@gmail.com,Teambaanisandhu@gmail.com,rodesrishty2@gmail.com,info@sudhirshivaram.com,famousram4849@gmail.com,gopalgoyalbrand@gmail.com,champdarshu@socialbird.in,balochfaiz25@gmail.com,maheeramhindu@gmail.com,pragati@monk-e.in,sagarsekh54@gmail.com,contact.siddhiidnani@gmail.com,jainlucky2828@gmail.com,team.priyankakd@gmail.com,singhanjalisingh052@gmail.com,srabanti.smile@gmail.com,sahilpreet8282@gmail.com,teamkhwahishgal@gmail.com,teamawaaztalks@gmail.com,thephoneroom7895@gmail.com,banerjeepriya14@gmail.com,jisahin75@gmail.com,teamrestyneha@gmail.com,deepakkinfo2@gmail.com,aryankatoch003@gmail.com,office@theppmtimes.com,laurengottlieb.inquiries@gmail.com,chitrayan.in@gmail.com,purabii.work@gmail.com,m.s.sriveeth@gmail.com,contact@thekolkatabuzz.com,sabiquiries@gmail.com,arbazshibikhan@gmail.com,Sanaateam09@gmail.com,kavyameera66@icloud.com,info@jobaka.in,Nandhakumar3k@gmail.com,info.sonikasingh@gmail.com,vaishnaviprakash005@gmail.com,malleshkannanperumal@gmail.com,info@voiceofsikkim.com,maheshindhar@gmail.com,rcute2747@gmail.com,ashmitap898@gmail.com,asrvofficial@gmail.com,naman.emwa@gmail.com,astrologergurmitbedi@gmail.com,jyotirikhari07@gmail.com,neeraj.jangid8741@gmail.com,manasvi.hello@gmail.com,yashchoudhary3344@gmail.com,contactbalrajsyal@gmail.com,mrohitvermavns565611@gmail.com,infoashishraikwar@gmail.com,luckyjain3592@gmail.com,ambreen.blutribe@gmail.com,sumitsagarraw99@gmail.com,foodbyomkar@gmail.com,madzmovies11@gmail.com,purbayanoffice.chatterjee@gmail.com,srinjoysarod@gmail.com,teamchinmayisripada@gmail.com,mahisahiba4065@gmail.com,business@techburner.in,sunayana@wearelit.co,business@raagexperience.com,pcrfoodchallenge.business@gmail.com,ritrishaadhikary386@gmail.com,profgeetsih@gmail.com,Buisness.SagarsKitchen@gmail.com,kajalofficial730@gmail.com,dhillonjammy@gmail.com,rajveerrabari786@gmail.com,Sainanehwalteam@gmail.com,enquiry@fossbytes.com,choudhury.tridha22@gmail.com,kumarharishankar692@gmail.com,surajchauhanyt01@gmail.com,boorasweety0449@gmail.com,iamtarunnofficial@gmail.com,priyankajadaunth@gmail.com,paraskalnawatwork@gmail.com,kashmiressencenews@gmail.com,connectingtania@gmail.com,sandysongs030@gmail.com,yamini27sb@gmail.com,entertainmentzone.45@gmail.com,awadhprajapati95@gmail.com,pawankumar852378@gmail.com,ritabhari.priyanka@gmail.com,teammishaofficial@gmail.com,kdboysamir@gmail.com,24nikitasoni@gmail.com,Officialiswaryamenon@gmail.com,amritadixitofficials@gmail.com,dr.aaadietya@gmail.com,arsh@artcraftblend.com,info@gautamcrystals.com,letsworktm@gmail.com,mdvasim49@gmail.com,collabwithkaash@gmail.com,mravaliaarohi@gmail.com,manjitsinghyahiya@gmail.com,mdevadwal40@gmail.com,manjeshgoswami9697@gmail.com,tanuj.virwani@gmail.com,sidvidrocks@gmail.com,iamkhushigadhvi04@gmail.com,surajprakash9931@gmail.com,anshukumarsingh0354@gmail.com,sansarkranti@gmail.com,collaborations@nikhilchawla.org,rambharosrb264@gmail.com,info@webpulseindia.com,bihar24liv@gmail.com,sahilbhat78645@gmail.com,raghavsachin39@gmail.com,shaifalidr23@gmail.com,prakashh5432@gmail.com,businessforaryanshi@gmail.com,shadotrasonika@gmail.com,santoor@digiptic.com,pj@pranimedia.com,hello@samyuktahegde.com,rsahir684@gmail.com,me@shetroublemaker.com,kingactor7317@gmail.com,majorkp7@gmail.com,digitalfaiyaz@gmail.com,contact@shivanshuagrawal.com,sidd.kushal95@gmail.com,bishnoiramchandra229@gmail.com,jpchoudhary9993@gmail.com,info@aarzookhurana.com,catchrudrajit@gmail.com,work.deshnadugad@gmail.com,hellow.amulya@gmail.com,kumarsanju4350@gmail.com,business.vishalparekh@gmail.com,bhartiritu291995@gmail.com,samiruddinsekh82@gmail.com,amitmishra7626@gmail.com,ajayhoodafoji@gmail.com,yogavedic5@gmail.com,jayasreenivasantv@gmail.com,harshpahal002@gmail.com,khushibaliyan.info@gmail.com,shuaib11100@gmail.com,wechitramedia@gmail.com,djharshphagwara@ymail.com,themostofus1997@gmail.com,business.thebongmedia@gmail.com,business@brindasharma.com,preityprerna@bluboxtalents.com,bindaazdeal@gmail.com,ghkumar9544@gmail.com,tanvisenjaliya0@gmail.com,lifeonroadsindia@gmail.com,vjashishtiwari@gmail.com,cchandru319@gmail.com,raftaarbharathnews@gmail.com,parisinghofficially@gmail.com,teamashishbhatia@gmail.com,maharajshrivjm@gmail.com,farinarahma2@gmail.com,punjabaabtak@gmail.com,wadalis11@gmail.com,muzamilhussainmalik029@gmail.com,priyanshukharwar60@gmail.com,officialmirnaa@gmail.com,aruntsr775@gmail.com,tota.pallab123@gmail.com,bboycurl123@gmail.com,loveonfloor@gmail.com,mehreengandhiofficial@gmail.com,varsha.brands@gmail.com,faysalftc4@gmail.com,sana.sns.khan786@gmail.com,nainaganguly81@gmail.com,chandanarthelp@gmail.com,av4717314@gmail.com,salonimittal.info@gmail.com,businesswithnithin2@gmail.com,mahi7.biz@gmail.com,contact.anantrastogi@gmail.com,mohangkp.gkp490@gmali.com,collabwithkushal@gmail.com,businessricky1m@gmail.com,pradipadhikary1654@gmail.com,goswami.devendra@gmail.com,payalmalik510@gmail.com,thamizhselvi@bluboxtalents.com,techiewizardinfo@gmail.com,teamrrbdigital@gmail.com,mihirbuisness@gmail.com,smartvivekk1@gmail.com,gabalev8@gmail.com,kalyani333anil@gmail.com,shivanshprajapati045@gmail.com,jasnyakj46@gmail.com,hahakaarproduction@gmail.com,bikewithgirl@gmail.com,thecityheadlines@gmail.com,deshbandhuofficial1@gmail.com,sherinzvlog@gmail.com,poojaakumari1999@gmail.com,devendra.arniya@gmail.com,shiivoham9@gmail.com,dishaseth332@gmail.com,jawaharkumarkc30@gmail.com,quwwateemaan@gmail.com,rambio128@gmail.com,vinodbhandarivinodbhandari4@gmail.com,workwithmansi21@gmail.com,kamaltanwar4233@gmail.com,rohit20596pandey@gmail.com,gourilaxmishort@gmail.com,teamapurrvasoni@gmail.com,sachinrc4@gmail.com,Hansika@hcmedia.in,teamactorbusiness@gmail.com,consultations.mitalirathod@gmail.com,roshanichampion09@gmail.com,rochit.biz@gmail.com,pintoojaiswal687@gmail.com,kanaktvonline@gmail.com,sapnavaid15@gmail.com,meetu.himadri@gmail.com,workwithmaithili@gmail.com,globalmalayalam2023@gmail.com,teamaarti29@gmail.com,anshulather1@icloud.com,rohitkumar238972@mail.com,itsme@rjaditi.com,ladybkitchenindia@gmail.com,contactshagun24@gmail.com,mrgoodluck404@gmail.com,drrobinradhakrishnanofficial@gmail.com,tushargandharva26@gmail.com,rishita.connect@gmail.com,team@brewbackers.com,iranju29@gmail.com,businessco334@gmail.com,imkunwar16@gmail.com,editornewsinsider@gmail.com,cimizehera@gmail.com,shrmaankur9@gmail.com,ankur1882633@gmail.com,flyingboyscollab@gmail.com,yokesh.doc@gmail.com,manishadancer@gmail.com,queries.tanayt@gmail.com,geetas.cooking@gmail.com,pr@chefdeenaskitchen.com,info@newstank.in,bzuvvy@gmail.com,kshamasinger44@gmail.com,trusharami@gmail.com";

// $emails = "puranmalmeena2121@gmail.com,shivani.paliwal9211@gmail.com,sharma.ramji157@gmail.com,ramneek13@gmail.com,diyaghosh2016@gmail.com,apscollabs@gmail.com,awwwnchal@gmail.com,hello@kavikumarmanoj.com,prabhjot24by7@gmail.com,digharamnagar22@gmail.com,teammakwanamahima@gmail.com,Manager@richaravisinha.com,rjpraveen.work@gmail.com,ga0732258@gmail.com,workwithnainika@gmail.com,adam7683@gmail.com,satishray.enquiry@gmail.com,apentertainment007@gmail.com,hi@bioscope.in,sandeeptripathi2506@gmail.com,ashureddyoffl@gmail.com,omtora123@gmail.com,pilotpradeepkrishnan@gmail.com,rajakumar4845@gmail.com,spelbermisab@gmail.com,adarshanand.info@gmail.com,shabnamravinder12@gmail.com,digital.rapl@gmail.com,aakhilesasakya@gmail.com,aswathysreekanthofficial@gmail.com,arssshad@gmail.com,jatinpratap98@yahoo.com,sneha.agarwal@hillockhotels.com,jitjitender123@gmail.com,noorin@monk-e.in,rramanrahi@gmail.com,teju.enquiries@gmail.com,officialsachinvermavs@gmail.com,yuvikachaudharywork@gmail.com,anketkumar074@gmail.com,havocsudhan001@gmail.com,payalskitchen29@gmail.com,vijaybdxzx@gmail.com,tkstudio321@gmail.com,rajveerfitness@gmail.com,newskhabarduniya@gmail.com,contact.aslimonalisa@gmail.com,nitinran4u88@gmail.com,sanakhanworkqueries@gmail.com,queenanjali9511@gmail.com,robinjindal88393@gmail.com,chouhanindrajeet08@gmail.com,gautamikawaleyt@gmail.com,kumar0676pushpendra@gmail.com,anam@monk-e.in,justjanvi@clout.pocketaces.in,funnyartsncraft@gmail.com,collabwithjaysoni@gmail.com,officialajaysharma07@gmail.com,justneelthings@clout.pocketaces.in,info@jansewanews.com,Sdmandal0055@gmail.com,brajeshkumarkushwah75@gmail.com,ssapna1983@gmail.com,mintuaabhojpuri@gmail.com,sonusonumali18437@gmail.com,susmitabeauty80@gmail.com,vibhorskater@gmail.con,harkiratkukreja@gmail.com,Sandhyashettyconnect@gmail.com,jaugafumoshahary@gmail.com,roshnihofficial@gmail.com,garyluofficial@gmail.com,p2787932@gmail.com,agrawalviny@gmail.com,singh.jigyasa007@gmail.con,rameshsahnienquiry@gmail.com,udaykumargond166@gmail.com,officialbanwarilal@gmail.com,Vatsprem876@gmail.com,mosam16000@gmail.com,teamdaizyaizy@gmail.com,si.anirudha@gmail.com,gunjanrana088@gmail.com,theyashch@gmail.com,rahulvaidyaentertainment@gmail.com,info@krishijagran.com,rjkartikofficial@gmail.com,nishayashash@gmail.com,sameerstaylo7@gmail.com,nilofarisani1986@gmail.com,mehaboobdilse@gmail.com,sandysongs030@gmail.com,raunak@sikhaid.ngo,rjmurari@gmail.com,karthiksuryavlogs@gmail.com,mamuchaudhary@gmail.com,arhussain9351@gmail.com,neelakkuyilplus@gmail.com,noor.celetreat20@gmail.com,businessforawh@gmail.com,info@qlegal.in,arbajshaikh8482@mail.com,admin@teamshahrukhkhan.com,officialruhisingh@gmail.com,contact@cricketforusa.com,usarkhel7@gmail.com,socialwhistle@gmail.com,teamparitosh@gmail.com,queriesforankita@gmail.com,singhtel@me.com,healthaapkioff@gmail.com,aihealth.help@gmail.com,Santoshh8905@gmail.com,caltechuniversity3@gmail.com,anshureddy929@gmail.com,rachitbhardwaj1992@gmail.com,aavesh.bussiness@gmail.com,moarifaslam@gmail.com,workwithmahi2204@gmail.com,samratsasmal95@gmail.com,payalmalikm94@gmail.com,teamelliavrram@gmail.com,chunnusss7447@gmail.com,bizzforsagar@gmail.com,ritsdhawanofficial17@gmail.com,yadavsantoshkumar8319@gmail.com,devendra20002@gmail.com,rupshamukhopadhya9@gmail.com,kolhapurdrkcollge@gmail.com,rashidkamaal0@gmail.com,officialaadilkhan@gmail.com,r24newsindia@gmail.com,aaditya.shukla@clout.pocketaces.in,theyashch@gmail.com,rrahulsudhir.team@gmail.com,diwanawriterhabib@gmail.com,kavyalsedani@gmail.com,mainuali8876@gmail.com,deepthisunaina47@gmail.com,kumarrandheer362@gmail.com,janvinewstar@gmai.com,beingbeingwomanwithchhavi@gmail.com,rohitshaw.14rs@gmail.com,humaaptaknews@gmail.com,vinovlogspromotion@gmail.com,woonewsofficial@gmail.com,myloveshalu20@gmail.com,kavyyahjagana.collab@gmail.com,ankushraja2422@gmail.com,contact.preksharana@gmail.com,videosmaker999@gmail.com,inderchahal818181@gmail.com,bluediamond.gov@gmail.com,rushi@famehunger.com,teamstockadviser@gmail.com,shobhaji1986.care@gmail.com,yhem5787@gmail.com,babalvinod@yahoo.co.in,ajaykumarmeenam5@gmail.com,swarupsingh4@gmail.com,teamivaansinghrajput@gmail.com,pv569660@gmail.com,twaritanagar@iplix.in,sahilvirwanibuzz@gmail.com,me@iamradhikaseth.com,dipugujjar715@gmail.com,mailramyapandian@gmail.com,mail2rprakasam@gmail.com,shivmarihal@gmail.com,rr2637307@gmail.com,business.thekfactor@gmail.com,shivamsingh37827@gmail.com,contact@karunyaram.com,satyam70241@gmail.com,khanmonis31@gmail.com,teamfilmfaktory@gmail.com,babluchouhan124421@gmail.com,connect@muzaffarpurnow.in,pandeyshiva892@gmail.com,priyan9224@gmail.com,ayankhan.ak157@gmail.com,dasoham@iplix.in,thegreatkhalidhaba72@gmail.com,workwithjagritipahwa@gmail.com,contact.rupaliganguly@gmail.com,ollyessedj@gmail.com,Bhaiyaji@afour.in,vineetsagar1993@gmail.com,flyingbeast320@gmail.com,ekantchauhan451@gmail.com,piyalighosh07610761@gmail.com,younickviral@gmail.com,akshara.kaarya@gmail.com,tamilanmarket2020@gmail.com,pikur6542@gmail.com,teamneetu@gmail.com,javedgani00786@gmail.com,contact@shivadahiya.com,gurpreet.influenceract@gmail.com,collab.nazmeen@gmail.com,depcyfashion@gmail.com,adioslifts@gmail.com,rohit.nh.rc@gmail.com,suryafastnewsofficial@gmai.com,alyapapuu@gmail.com,india2047in@gmail.com,preciouspictures24@gmail.com,mallufamilyvsp@gmail.com,amyra@ohana.co.in,info@gauravgera.com,saranareenofficial@gmail.com,deepikashukla875@gmail.com,rohitsinghania1126@gmail.com,rakeshtikaitofficial@gmail.com,Sanjuchoudharybusiness@gmail.com,premkumar701668@gmail.com,reachus@ashishvidyarthi.com,desidialoguedialogueking@gmail.com,alameenshereena2810@gmail.com,nirajmsajsp@gmail.com,nitish@wesocializeu.com,shivamprison94@gmail.com,newsdaily24nd@gmail.com,rskbilochpuratips@gmail.com,priyankasandeep.092@gmail.com,susmitabeauty80@gmail.com,barbie2403@gmail.com,williamptrck15@gmail.com,garhwaltak0912@gmail.com,akhijiblog@gmail.com,newsdesk@thekashmirmonitor.net,apoorvaarorawork@gmail.com,gurpreetjatana1997@gmail.com,mehtapansariassandh@gmail.com,work.krishmaa@gmail.com,joinsif@gmail.com,pravindeore@nickpatmedia.com,Ruhanisharmateam@gmail.com,deysadhan674@gmail.com,kashish.k17squad@gmail.com,dimplejp2@gmail.com,ddanceacademyjaipur@gmail.com,biswanathpaltu@gmail.com,drtechearner45@gmail.com,sajeeshunni@gmail.com,rafiyacollab@gmail.com,odiaexpressofficial@gmail.com,g9497131@gmail.com,kafichauhan16@gmail.com,localpanditapp@gmail.com,sandhyasargam3611@gmail.com,sanrisshlovers@gmail.com,rahulvlog21@gmail.com,prachityagi1101@gmail.com,workwithanah@gmail.com,rahiskhan8294@gmail.com,arbazpatel.info@gmail.com,deepakrawat531@gmail.com,vikkuchawand@gmail.com,monujangid1928@gmail.com,dikshasingh553@gmail.com,sumedha1429@gmail.com,rukserlaskar11@gmail.com,princisanju999@gmail.com,samskruthyshenoy@protonmail.com,ibrajputteam@gmail.com,roshnisingh8276@gmail.com,surilieggautam@gmail.com,bhanwarsinghpalara1@gmail.com,karantackerenquiries@gmail.com,rinasingh0111948@gmail.com,GYANBUSINESS94@GMAIL.COM,solimali75763@email.com,andreajeremiah.pr@gmail.com,contact@mediahalchal.in,bakshiindeep@gmail.com,keshabdeyofficial@gmail.com,business.shefalibagga@gmail.com,amitrai1498@gmail.com,patramihir0@gmail.com,singh.manjeet20397@gmail.com,Business.kanikamann@stellaar.in,shankhasoumya@gmail.com,enquiryy@abraakadabrashow.com,globalbharattv@gmail.com,karandoeseverything@gmail.com,jwngsharboro1@gmail.com,shoonyasri@gmail.com,officialsona@hotmail.com,nazinazirshaikh400010@gmail.com,ram.prajapat004@gmail.com,shivajyothimanthri@gmail.com,prateekroy783@gmail.com,mr.akakkar@gmail.com,yumcurry88@gmail.com,teamshivangijoshi09@gmail.com,bk3900871@gmail.com,officialjugnidhillon@gmail.com,facttoonpur@gmail.com,rouf810@gmail.com,luckybanna118k@gmail.com,desiindiapage@gmail.com,team@vyascard.com,jbharatenquiry@gmail.com,work.guffutherider@gmail.com,amirmalik7534@gmail.com,ajarajput200@gmail.com,kalpeshd18015@gmail.com,admireirfi9819@gmil.com,ak7064389@gmai.com,sharvan.patel92@gmail.com,pranitha.enquiries@gmail.com,kumarnikhil9534@gmail.com,Luisagomezphotography@gmail.com,www.alakbarmansiuli@gmail.com,alkalkas9178@gmail.com,matirkhacha@gmail.com,manjurajbanshi59@gmail.com,manjuniks@rediffmail.com,poojakhatkarcomedy@gmail.com,Ushasibusiness@gmail.com,saanvemegghanaa@gmail.com,indianasmrworld180123@gmail.com,ankitverma65sp@gmail.com,suparstarrajaofficial@gmail.com,Storyadda007@gmail.com,manuchoudhary519@gmail.com,contact.mizoplays@gmail.com,sunitapathakballia@gmail.com,founder@masterkey.media,thefoodiehat@gmail.com,prashantkiradshorts@gmail.com,ravitafilms1@gmail.com,jubinshahteam@gmail.com,jashdhokavlogs@gmail.com,harshtantia2812@gmail.com,swatimonga13@gmail.com,kareema@dcaa.in,zeeadda72@gmail.com,anielilu@gmail.com,unexploredbpp@gmail.com,mohitkapoor830@gmail.com,barsakiranimegha@gmail.com,sahdevpiyush12@gmail.com,bansilalpanchal0@gmail.com,teamrashmigupta@gmail.com,theuptvnews27@gmail.com,ibhaveshmanglani@gmail.com,luveenalodh@gmail.com,karthickn235@gmail.com,contact@thelivetv.in,boysartistofficial04@gmail.com,abhishek.kodan@gmail.com,anushrimane140@gmail.com,gomindonbusiness@gmail.com,ashokkumarrao100@gmail.com,Workwithas12@gmail.com,dhurvimom@gmail.com,rajansanatanibusiness@gmail.com,mathsatyourfingertips@gmail.com,apihu666@gmail.com,maniakiduniya@gmail.com,lakhanrawat001@gmail.com,parth@iplix.in,contact@nrityashakti.com,business@technologygyan.in,vijenderbeniwal99@yahoo.co.in,kovairubisisters@gmail.com,contact@dashmani.com,teamabhishekd91@gmail.com,sathisoren649@gmail.com,thebarmer04@gmail.com,inquiries.aryanpreet@gmail.com,binayaksingh04@gmail.com,palaksindhwani11@gmail.com,villaticfoodsofficial@gmail.com,senseiscapecollab@gmail.com,contact@unbelievable-facts.com,falgunichaudhari2003@gmail.com,chowhananikriti@gmail.com,deepjyotibora75542@gmail.com,mboradelhi@gmail.com,artarenacontact@gmail.com,mail@abhijeetkain.com,rajdeepgifty6@gamil.com,vanvanshitamishra272@gmail.com,inshaf24i24@gmail.com,sonusikder95@gmail.com,businessenquirydivya@gmail.com,simranyadav7325@gmail.com,aayushiivermaa.team@gmail.com";

// $emails = "vfxsunil252@gmail.com,querieswithpankaj@gmail.com,shobhajeeoffical121@gmail.com,workwithabeeyash@gmail.com,pk342300@gmail.com,kaminichoprahanda@gmail.com,iakashguptaofficial@gmail.com,agrahari2026@gmail.com,Meghakeshri234@gmail.com,psychoshayar01@gmail.com,vivekanandtiwari171@gmail.com,vinaysinger9@gmail.com,rakeshpk75439@gmail.com,nehagaikwad187@gmail.com,officialnehasinghrathore@gmail.com,akhilunninooranad33@gmail.com,kamleshs442@gmail.com,gauravyadav.k@urpopular.com,workingwithyc@gmail.com,richaangel023@gmail.com,national24times5555@gmail.com,teamspruhajoshi@gmail.com,filmybegum@gmail.com,teammaasoomshankar@gmail.com,starkyaman@gmail.com,fanclubrohitshetty@gmail.com,teamashwin444@gmail.com,soniasharma.in@gmail.com,teamkajaldubey09@gmail.com,nskiduniya@gmail.com,reshreshmagovindrathod@gmail.com,zjunghai@gmail.com,anjalipavan.attota@gmail.com,workfactoholic@gmail.com,ravidhull@gmail.com,ayeshabegam0321@gmail.com,arnavactor4444@gmail.com,welcome@psifiakomedia.com,contactagustanley@gmail.com,contact@femanji.com,attlipromotion@gmail.com,sharmaashok597@gmail.com,gayathrifromaminjikarai@gmail.com,Nehachauhan091120@gmail.com,sanatanshorts121@gmail.com,24eesha.agarwal@gmail.com,kavitadhamijamiglani@gmail.com,quinthup1999@gmail.com,satyenderkumarjakhar@gmail.com,maroof@culmencreative.com,milisarkar7264@gmail.com,singersdesk@gmail.com,panditsfood@gmail.com,skillguidence@gmail.com,raginitiwari8544@gmail.com,hashmisaiyed9@gmail.com,emerson@mecatronica.io,rkgodarakailash@gmail.com,ashmitashmitasingh2764@gmail.com,kaif.ramy10@gmail.com,gymeducation1@gmail.com,darshanabanikwork@gmail.com,ayush.mehra@clout.pocketaces.in,diniraah@yahoo.com,Mishra.shridhar27@gmail.com,runyalsalman20@gmail.com,business.kajalshrivas@gmail.con,prashantkumar597ptn@gmail.com,vaijinathbade0@gmail.com,gymismylove@yahoo.com,teamsherrnavaz@gmail.com,pramodkumarsaini50@gmail.com,rakeshbarman2005r@gmail.com,cinematographyinfo@gmail.com,skdanish912@gmail.com,shivanimohandas@gmail.com,officialthugesh@gmail.com,pyudhisthar07@gmail.com,business.varsha02@gmail.com,2012ankitfitness@gmail.com,viraj.ghelani@clout.pocketaces.in,Infoshruti.d@gmail.com,ayadavtkd@gmail.com,fitnesslovrs@gmail.com,avinash@oneclub.io,republicbihar24x7@gmail.com,ateebimtiyaz.iimun@gmail.com,me.michael@hotmail.com,contactsanchitabashu@gmail.com,ankitadavelove@gmail.com,namaste@templegirl.com,rajpradeep20436@gmail.com,dreamcreatormarketing4@gmail.com,24liveassam24@gmail.com,suvopriti188@gmail.com,sapnagoyal051@gmail.com,chatkara231194@gmail.com,madangowri@mcholas.com,mehtavikalp@yahoo.in,sirprateek137@gmail.com,aalokshaw2011@gmail.com,amairashahnawaz01@gmail.com,aliraveena705@gmail.com,Contactsakshikeswani@gmail.com,bohogirlthat@gmail.com,itqacademy@yahoo.com,ningaraj@wemakeartist.in,jokeshijokesreal@gmail.com,durgagandhipromotions@gmail.com,prabhatonlinenews@gmail.com,msubhashreeganguly@gmail.com,pinkysochbadlo99@gmail.com,healthglossy1@gmail.com,riyamavi.business@gmail.com,anishisnotcool@gmail.com,smartcontentacademyorg@gmail.com,TeamSumedh31@gmail.com,Contactshraddhaarya@novacdigital.co,blackhole-100024352778930-1537761038@devnull.facebook.com,adopixofficial@gmail.com,collaboratewithriya@gmail.com,contact.aayushsapra@gmail.com,geena@itscrown.com,ravinderv954@gmail.com,yprem5148@gmail.com,pahadiyaofficial@gmail.com,shanmukhxbrands@gmail.com,husnashk92@gmail.com,laxmanbharti41@gmail.com,suniljangra.jkd@gmail.com,laveshcomedianinfo@gmail.com,skpbbnews@gmail.com,niharikainfluxia@gmail.com,mdyakub620039@gmail.com,extrovertindianofficial@gmail.com,ragnikumarup74@gmail.com,insaneamir@gmail.com,krishna@dca.co,pmtoonsofficial@gmail.com,kanikasharma71272@gmail.com,Promot.dreamprincess@gmail.com,ashi.khanna@clout.pocketaces.in,mail@vijayamedia.com,srf.ansari007@gmail.com,work.bhagyabro@gmail.com,ddcnewsofficial76@gmail.com,workwithupneet@gmail.com,sharaddha4u@gmail.com,swamistudiomanager@gmail.com,ssentertainmentoficial@gmail.com,Mrmrabusiness@gmail.com,Devilalmeharda050@gmail.com,ashokgujjarbusiness@gmail.com,rrevorty@gmail.com,hashir@beyondfolks.com,Payalsoni0794@gmail.com,rashikhairwar20@gmail.com,contact@digitalsukoon.com,dheerajdhoopar1@gmail.com,anujanuj30@yahoo.co.in,parimeena410@gmail.com,jeemboombhaa2.0@gmail.com,thenewsofficialmail@gmail.com,snax@8bitcreatives.in,aloneroyal029@gmail.com,mdumarali086@gmail.com,nehafunandfitnesss@gmail.com,ommeey38@gmail.com,tgraja77@gmail.com,naveenyadav0111@gmail.com,reshurocks89@gmail.com,abbiikrish@beyondfolks.com,thefinalnewskerala@gmail.com,roshninandiofficial@gmail.com,bhawna3087@gmail.com,sumitdivya98@gmail.com,blackbharattv@gmail.com,sharmasaloni258709@gmail.com,scrillakingfeature@gmail.com,jhonypandey7@gmail.com,workshivin@gmail.com,hybornmusic@gmail.com,rockysharmacontact@gmail.com,teamshreyasidarora@gmail.com,saurabhkashyap7887@gmail.com,Business.krystle@gmail.com,pmeena03@gmail.com,prathyushapanasa@gmail.com,workwithshivangi06@gmail.com,abhyudayaslayypoint@gmail.com,bengallivenews@gmail.com,theshivampanditofficial@gmail.com,alphamindsetjournals@gmail.com,dinesh@productioncrew.in,mehjabinoor786@gmail.com,asthatripathiofficial@gmail.com,info@autofreak.com,contactchotiphilim@gmail.com,meltblogs@gmail.com,officialfaentertainment@gmail.com,muskaan.k.jnp@gmail.com,roguishboy786@gmail.com,info@coimbatoremapla.com,rk7986148@gmail.com,thenewspaperofficial@gmail.com,aasmeenkhan786@gmail.com,sales@pahalnutrition.in,dyaludayaydv@gmail.com,inoxentdanish912@gmail.com,team.farrhanabhatt@gmail.com,minionsworld51@gmail.com,anjaliverma.media+ig1@gmail.com,aryancleanaperture@gmail.com,ulfatulfat637@gmail.com,tejnewsnow@gmail.com,jasmin@stellaar.in,contact@amazingfoodvideos.com,ubmp.india@gmail.com,support@shyamgovindsar.com,gurmeetdebina7@gmail.com,colourlabcraft@gmail.com,payaldhare@8bitcreatives.in,Neha2singh0000@gmail.com,kishanprajapati8285087@gmail.com,info.gurleenpannu@gmail.com,rittwiknaiya@gmail.com,teamniharikatiwari@gmail.com,akhilpoddarofficial@gmail.com,workfor.bhahuk@gmail.com,charul.malik@gmail.com,amankrsinhamit@gmail.com,enquirytanyasharma@gmail.com,info@reliablemedia.in,contactenglish.crate@gmail.com,simmy123rajput@gmail.com,info.bollywoodunplugged@gmail.com,nr27.enquiries@gmail.com,suhailkhan80577@gmail.com,adityathakur5248@gmail.com,sonamgupta363636@gmail.com,loveneetvalecha23@gmail.com,therks911@gmail.com,enquiries.arshdeep@gmail.com,exam4arman@gmail.com,sakshiprajapati7275@gmail.com,mk80061991@gmail.com,tanishkapur.vc@gmail.com,sudipadss94@gmail.com,plusdrive1555@gmail.com,aryaanali7860@gmail.com,puttanabram@gmail.com,Surajrajput544570@gmail.com,shobhakumari85988@gmail.com,nayakgandhi62@gmail.com,maharashtradesha7@gmail.com,iamsatz321@gmail.com,newsexplorer123@gmail.com,sangramsinghofficial@gmail.com,sagarreels55@gmail.com,mesakthiraj09@gmail.com,workwithmovers@gmail.com,twinthrottlersttf975@gmail.com,imailemiway@gmail.com,pmbiharientertainmenet1212@gmail.com,manager@ketakeemateygaonkar.com,healthyindkitchen@gmail.com,businesswithkushal@gmail.com,teamvishalpandey@gmail.com,kanakactress@gmail.com,info.beliefhospitals@gmail.com,bigb45791@gmail.com,nisha.enquiry@gmail.com,anuju201@gmail.com,info@aerreo.com,nrkcomedyvines@gmail.com,romitprasher@gmail.com,ranadipika74@gmail.com,pipara.vikash@gmail.com,rkunche999@gmail.com,riyakasera41@gmail.com,Collabwithshrutika@gmail.com,pogalparistanexplorer@gmail.com,team.bangruraja@gmail.com,sc8858810@gmail.com,anjusingroulanjna@gmail.com,businessabhishek15@gmail.com,purwanchalsamachar@gmail.com,teamtariq065@gmail.com,desiudanbazz@gmail.com,vnbboy54@gmail.com,contactdronolphy@gmail.com,adilcool987@gmail.com,wildworlddocumentary@gmail.com,vijender.bhaiyaji@gmail.com,heenaprajapati068@gmail.com,ssapnameena014@gmail.com,ky4766177@gmail.com,work@janhvisingh.in,pravingnavik@gmail.com,jhanceboyz2@gmail.com,pradipdip002@gmail.com,writetodevichitralekhaji@gmail.com,mursaleenazizialtafi@gmail.com,grewalmusicsukhdeep@gmail.com,sandysaha777@gmail.com,zabedalam432@gmail.com,info.shubhankarmishra@gmail.com,vijaybind43@gmail.com,Daniel@suncityent.com,mahuaganguli85@gmail.com,akashpanjarkar3@gmail.com,enquiry@foodforshot.in,kazimabbasibuisness@gmail.com,barkhatiwari.biz@gmail.com,here@mysteriesrunsolved.com,farooquishadan870@gmail.com,sunnyfamilygk@gmail.com,prateeksharmagk@gmail.com,mail.sitaramtv@gmail.com,hmofficial47@gmail.com,ashkarhakkeem1997@gmail.com,asthaaps2317@gmail.com,murtaza@filmymantra.com,lambalambarohit64@yahoo.com,sharmadivyenndu@gmail.com,bhukkadnumberone@gmail.com,themridul@sociopool.in,Vrdigitalmediaofficial@gmail.com,rajatpawar542@gmail.com,info.dreamgirl15@gmail.com,nawabshaikh280@gmail.com,piyushpal651@gmail.com,workforkisan@gmail.com,rinkutitwal@gmail.com,office@sonusharma.in,desertslife792@gmail.com,foreversaloon6@gmail.com,sweetnidhi27@gmail.com,samyukthashanmugha@gmail.com,aenulcomputer@gmail.com,mangeshmusic@gmail.com,ramkumar08092004@gmail.com,brands.vaishnavi@gmail.com,amanraj91@gmail.com,masoom@stylefiesta.com,business.amjad178@gmail.com,suzzanemalik.sm@gmail.com,sonirajbhar487@gmail.com,mukherjisourodip@gmail.com,abhaypratap345067@gmail.com,teamteamkaajalvashisht@gmail.com,shaktisingh739891@gmail.com,durgesh.xd@gmail.com,aakaashchopra@gmail.com,kamalthind432@gmail.com,roshniwalia.work@gmail.com,ruhaanika@exceedworld.co.in,kumarpintu4416@gmail.com,manjul@oddplanet.in,yogesh.projektvibe@gmail.com,angad_hasija@yahoo.com,ishapundeer728@gmail.com,collab@badabusiness.com,sahilkhannt@gmail.com,trishlamaa@gmail.com,sharmapratima700@gmail.com,sourabhpatelbb12@gmail.com,dakshprajapati826@gmail.com,unityentertainment111@gmail.com,meghnapatelmanager@yahoo.com,vikasnigem44784@gmail.com,hinabharti264@gmail.com,sk213304@gmail.com,tjquotes19@gmail.com,mohmmadrashidkhab@gmail.com,buddhadev049@gmail.com,sameerkhan93196256@gmail.com,Meenagupta61751@gmail.com,jai@techiela.tech,krishikalullaofficial@gmail.com,zeejawaan@gmail.com,pujakadhiraj@gmail.com,streetworldz709@gmail.com,shahivikas1997@gmail.com,padosanrajasthani@gmail.com,business@nitibhakaul.in,kaldal2021@gmail.com,jordanjordanmanali1996@gmail.com,foxxypcgamer@gmail.com,workwithalamin07@gmail.com,railgyankoshrgk@gmail.com,Workwithofficialsahiljoshi@gmail.com";

// $emails = "afrozrani037@gmail.com,sauravsoniofficial07@gmail.com,komalcrazy4@gmail.com,mykisandost@gmail.com,shailesh45094@gmail.com,fitnesswithnikita95@gmail.com,jinitinjoshi@gmail.com,ashmeetgulhati@gmail.com,Collabwithpriyanka@gmail.com,info@pregnancyfoodguide.com,bhushanpattiyal@gmail.com,sarcaaster@gmail.com,sumankorrai7@gmail.com,ektarmaru@gmail.com,deeptimishra872693@gmail.com,umarshorts088@gmail.com,business@isakhan.in,gopajans734@gmail.com,manage.creatorsking@gmail.com,fitwithnaina@gmail.com,mahipaswan995@gmail.com,diwalirangoli8@gmail.com,info@sproutstudios.in,anandshukla1594@gmail.com,teammallikasingh1@gmail.com,cuteclickz.biz@gmail.com,info@aparupadey.com,scout@revenantesports.com,singhpinkss999@gmail.com,iampkboi@gmail.com,avchiavchiteviraj@gmail.com,rioriothakur345@gmail.com,collaboratewithsamsameer@gmail.com,prajapatisanjay420@gmail.com,ankur@nocturnnal.in,muzicpiece@gmail.com,srivastavmediaworks@gmail.com,rishabhshukla.biz@gmail.com,shikha101998@gmail.com,contactharsh721@gmail.com,designs.reet@gmail.com,barsharani.bishaya.new@gmail.com,bestdr84@gmail.com,vikkasmanaktala@gmail.com,royant90@yahoo.com,sajjualiofficial27@gmail.com,shubhamdubey1414@gmail.com,priyagoswamii777@gmail.com,mujassimkhan1511998@gmail.com,nagendarsharma279@gmail.com,sayalisanjeev9@gmail.com,mdraja017065@gmail.com,kamalpreett291@gmail.com,devilal.789165@gamil.com,pahurkarsandhya7@gmail.com,suhail19262@gmail.com,sreekanthvettiyar90@gmail.com,shifanetworkbusiness@gmail.com,mayuri@eypcreations.com,mishmeedas.ig@gmail.com,otinews24@gmail.com,Narsirammakad@gmail.Com,princessrose.gp@gmail.com,collaborationsajaymeenaartist@gmail.com,businesswithrahul.mampi@gmail.com,kumawatsarita845@gmail.com,divyaagarwal4444@gmail.com,saumyapathak421@gmail.com,raveena@bluboxtalents.com,pkofficial1214@gmail.com,info@manavmanglanimultiverse.com,nagpurbuzz1810@gmail.com,kaushalkumarmukesh@gmail.com,nitinravi2021@gmail.com,suresh11371137@icloud.com,shyamsundershaw750@gmail.com,saradindubiswas42@gmail.com,aneeshexx@gmail.com,mithunkumarv880@gmail.com,panwarr547@gmail.com,bhagyashalimusic144@gmail.com,daminichauhan989@gmail.com,suddimane104@gmail.com,rahul.solanki0751@gmail.com,facts2focus@gmail.com,Contactme.ishayadav@gmail.com,Hkgillsonu@gmail.com,businesswithbeingnavi@gmail.com,astro.sakshithakur1@gmail.com,madeforfoodie@gmail.com,Throanofart@gmail.com,shoebkhan90579511@gmail.com,vanshofficial7887@gmail.com,barikanuva48@gmail.com,adityarajbhar7030@gmail.com,workwithashwinkumar@gmail.com,digital.owner@time7.in,Jyotibundel@arrowsportsentertainment.in,rashtraputri@gmail.com,rajgroverworks@gmail.com,mindprogramming01@gmail.com,office@shivangsharma.com,snehashankarsinger@gmail.com,workwithpankit@gmail.com,selfish.bande@gmail.com,sunnysuperstarcontact@gmail.com,nituyadavofficial02@gmail.com,rajushanthinilaya@gmail.com,eshachawla63@gmail.com,mehtavikrantr@gmail.com,jeetbora05@gmail.com,jaipuriajodi@gmail.com,rajprajapatikumar974@gmail.com,workmeenakshidixit@gmail.com,bhoomi@blubox.media,narendramalik99@gmail.com,shubhamteotia0029@gmail.com,bigbshashikant.pedwal@gmail.com,teamaaryamannsseth666@gmail.com,bhavishyaastro108@gmail.com,rjpawar162004@gmail.com,businessanilkhariya@gmail.com,krrajeevgautam@gmail.com,sharmarohtash090@gmail.com,maasaraswatitrcst@gmail.com,englishbuzz21@gmail.com,saifigul757@gmail.com,jigneshkaviraj000@gmail.com,contact@karnatakatimes.com,vanshaj.singh@revenantesports.com,fawazen08@gmail.com,officialjokerquotes@gmail.com,ramshasultanwork@gmail.com,solotraveller123@gamil.com,mrdilshad005@gmail.com,singhaniar620@gmail.com,unrealenquiries@gmail.com,super10.computer@gmail.com,hansdeep92laadu@gmail.com,anshukumarsingh0354@gmail.com,bbikershah001@gmail.com,manvendrainfluxia@gmail.com,nonu534454@gmail.com,contactrubinadilaik@gmail.com,dk3216@yahoo.com,saurabhsingh851214@gmail.com,thenewspostpunjab@gmail.com,kunaalvermaa@gmail.com,loveindianpage111@gmail.com,MissionGreen.NGO@Gmail.com,vijaylaxmis245@gmail.com,amant80054@gmail.com,sachinmann.info@gmail.com,hello@digitruction.com,Saifigul757@gmail.com,arunchouhanofficial@gmail.com,maliksharukh794@gmail.com,sujeetvedraj@gmail.com,asarckar@gmail.com,ankitjack.business@gmail.com,ranju.voda@gmail.com,surajroxofficial875@gmail.com,hruclive@gmail.com,kolkataexpress.ke@gmail.com,pihucollab@gmail.com,rajivdixitjiofficial@gmail.com,asthatiwary@gmail.com,jadavankit.k@gmail.com,sjha47372@gmail.com,jeevansakshiinfo@gmail.com,teamibrahimsoul@gmail.com,rameshmanivmr@gmail.com,amitkataria624@gmail.com,rdpmarketingmumbai@gmail.com,angelraj5544@gmail.com,info@earthdigitalmedia.in,adancer066@gmail.com,contact@anuradhasriram.com,Gauravchopraaofficial@gmail.com,divakardivu1432@gmail.com,teamlovelysharma@gmail.com,kumawatpoonam874@gmail.com,rachusumu63@gmail.com,arjun.pandey@clout.pocketaces.in,insarkhan1402@gmail.com,querieswithmeenakshi@gmail.com,teamcinistore@gmail.com,sarahiskhan1@gmail.com,suldipkumarray@gmail.com,aditiraj7577@gmail.com,satyaindia787@gmail.com,azharansaritaz@gmail.com,sharirikshiksha00000007@gmail.com,Business.createwithsid@gmail.com,zohannmohd2@gmail.com,infojasleenwork@gmail.com,gk819124@gmail.com,apachho@gmail.com,paharivibes3@gmail.com,kapilpal1963@gmail.com,smgadgetsvlogie@gmail.com,r3041354@gmail.com,tamkeenkhan.info@gmail.com,info.realshit@gmail.com,business@ankitbhatiafilms.com,feelmuneeb@gmail.com,pteetmehak@gmail.com,healthcaredecent@gmail.com,sunnychopra811@gmail.com,jantapluslive@gmail.com,mushahidkhan@ymail.com,jitendrapatel76315@gmail.com,Paltelecom0707@gmail.com,akashuybusinesss@gmail.com,sunraah7@gmail.com,harendrakumar09661@gmail.com,nupurrkashyap@gmail.com,digha0.fb.22@gmail.com,sharonv.lvc@gmail.com,mohinidevikha@gmail.com,sejalkaur41@gmail.com,icssonepat@gmail.com,priyank@legaxy.org,connect@greenmangomore.com,charukandhari1111@gmail.com,tboss2025@gmail.com,m97279832@gmail.com,prateek.kwatra26@gmail.com,karnalrockstars2017@gmail.com,rahuldost.96@gmail.com,teamarchita@gmail.com,sharmamukulwork@gmail.com,sk398499@gmail.com,shobhaji1986.care@gmail.com,kiranschauhan6@gmail.com,shaukatmalik653@gmail.com,amazingindianews@gmail.com,national24times5555@gmail.com,shivani@ringlightmedia.com,yunuskhan.yk75175@gmail.com,contact@palakmuchhal.org,officialronnybuisness@gmail.com,ankitadas7430@gmail.com,official@masoomsharma.in,surestudy851214@gmail.com,Anupmayadavmusic@gmail.com,dhanwateabhishek510@gmail.com,mail.nisarahamed@gmail.com,jitendrakumar916615@gmail.com,vivek152358@gmail.com,rushnanoor88@gmail.com,khelmasti77@gmail.com,healthflashy@gmail.com,artistrosesardana@gmail.com,omveermehra@yahoo.com,info@facemagazine.in,sandeepkr.sem@gmail.com,varunaditya91@gmail.com,ilyaskhiladi83@gmail.com,admin@thrivingstudio.xyz,sayalipatil7455@gmail.com,advikabharadwaj05@gmail.com,dikshamohanpawar@gmail.com,info@newstank.in,vkgaming31390@gmail.com,meenaram97262@gmail.com,collabxcollab.net@gmail.com,engsubh2020@gamil.com,pkmedia1950@gmail.com,iamsatz321@gmail.com,muhammadyusuf1198995@gmail.com,sharad_malhotra09@yahoo.co.uk,premchandra512@yahoo.in,jsrcreator39@gmail.com,drhitishamalhotra267@gmail.com,workwithdippp@gmail.com,manishbhagaat@gmail.com,monisagar175@gmail.com,helloshaswatik@gmail.com,ramishshakebjaved@gmail.com,govindk5860@gmail.com,Teamgippygrewal@gmail.com,manishexplains7@gmail.com,umarriazwork@gmail.com,mrvicky0303@gmail.com,pearleproductions2020@gmail.com,jpjaredaa@gmail.com,ankur@oml.in,deepakkumar5490@gmail.com,zainab@zaarisarts.com,shubhottamkumar@gmail.com,Rajeshrawatme2@gmail.com,dhruv.jurel@pinkseamanagement.com,rohit20596pandey@gmail.com,anand.biz207@gmail.com,chalahawayeudhya@gmail.com,Kkundrra.work@gmail.com,chhotufoundation@gmail.com,rameshoffcialbishnoi@gmail.com,chandaandfamilyvlogs@gmail.com,partnerships@spaceofcinema.com,monal1350@yahoo.com,sachinthengepatil@gmail.com,littledanish8@gmail.com,sunilkumar06184@gmail.com,00vikaskr00@gmail.com,sksamb21@gmail.com,hustlingrajan1@gmail.com,anuvutioriginal@gmail.com,vetrikolamayil@gmail.com,ojasvivermadance@gmail.com,saloniyaapafs@gmail.com,raushan9729@gmail.com,arvindahariarvindahari9@gmail.com,tannurawat823@gmail.com,AnkurJatuskarann@gmail.com,allindiaadabbusiness@gmail.com,gursevaksingh013@gmail.com,thehelpingindian@gmail.com,umeshparmartabpafire@gmail.com,muskansrivastava221@gmail.com,deepkumar456677@gmail.com,rishirajawat787@gmail.com,sanjaykrcha786@gmail.com,sn7713272@gmail.com,ayushsharma7646708@gmail.com,voice.info82@gmail.com,loopstarmedia@gmail.com,varnavpandey005@gmail.com,ruchimfp3@gmail.com,vimalsingh237@gmail.com,badsharocke@gmail.com,workforkhatambhai@gmail.com,collaboration.arun@gmail.com,aftabkhan16211@gmail.com,ahmadkkafeel90@gmail.com,archupal122@gmail.com,rdey8616@gmail.com,workwithmaxdesifitness@gmail.com,admin@technotification.com,mrandmrsgujraati1122@gmail.com,kumarividhi6299@gmail.com,ytsendcontent@gmail.com,contact@greenstonelobo.com,yashitak1998@gmail.com,anchaldhama1@gmail.com,savitridevi70862@gmail.com,thecinemanerd01@gmail.com,fractalenlightenment@gmail.com,saurabhbhosale1975@gmail.com,menikaverma523@gmail.com,sanjaykumar802530@gmail.com,sdmrahulsinha@gmail.com,allkhabartak0@gmail.com,swatishorts108@gmail.com,shafiurrahman516@gmail.com,aananthsteelandfabrication@gmail.com,rasoinirani@gmail.com,mrcrush01234@gmail.com,shivrajSingh73754@gmail.com,sarojsaini7737@gmail.com,cookingfun00@gmail.com,info@thebabbumaan.com,lightheartofficial82@gmail.com,contactgreenchillies@gmail.com,collaboration@beautiful-you.in,rajubhai4439074@gmail.com,pardumking7@gmail.com,lawadvisory0@gmail.com,upadhyayd2023@gmail.com,punammoond.info@gmail.com,pandeyjee702@gmail.com,astrokapilpandit@gmail.com,mushariqsaifi0099@gmail.com,ohaideransari@gmail.com,Teammausamnagpal@gmail.com,joadsindia@gmail.com,singhkhushi1281@gmail.com,Toshidwivedi720@gmail.vom,ks147971@gmail.com,kannada@filmibeat.com,Neha.mishra104@gmail.com,kishankumarmukhiya297@gmail.com,info@gujjurocks.in,mohdsuhail8395@gmail.com,lohasinghbusiness@gmail.com,subhashvlog46@gmail.com,contactsurajrox@gmail.com,akdancer55@gmail.com,zohuzohan39@gmail.com,Kakaji1794@gmail.com,naraniyaravi1@gmail.com";

// $emails = "nandnitrivedi03@gmail.com,karanbadodiya121@gmail.com,businesswithranjeetmeena@gmail.com,jitlalk183@gmail.com,sandeepbarouli@gmail.com,insha.ghai@clout.pocketaces.in,aloksinghgymnastic@gmail.com,balramchauhan3216@gmail.com,pankaj.verma8813@gmail.com,attaullakhanfans@gmail.com,vmdewasi9166@gmail.com,togunjansingh@gmail.com,Rozxy416@Gmail.Com,kpatelkamlesh1@gmail.com,laxmankr721@gmail.com,performingkhushi@gmail.com,bunnyupstar@gmail.com,soumen.inorg@gmail.com,nikitaBhardwajbz@gmail.com,nehahetta90@gmail.com,rahreh846@gmail.com,zinneroff@gmail.com,awaretvhindi@gmail.com,Connect2bihariladka@gmail.com,chandan25121991@gmail.com,vishavnathtushar@gmail.com,Palakmishra766@gmail.com,kabilnews@gmail.com,brownkuditeam@gmail.com,pratiikshinde36@gmail.com,62weststudio@gmail.com,contact@dhruvrathee.com,connect@greenmangomore.com,prajabusiness01@gmail.com,manavrajput0201@gmail.com,vg686741@gmail.com,spathan07693@gmail.com,rajthakur199q@gmail.com,biharikgg2015@gmail.com,g8348036@gmail.com,ali.talkz.1976@gmail.com,zahidmd468@gmail.com,sgambhir76@gmail.com,sweta8009928721@gmail.com,officialanupamsavera@gmail.com,loopmedia833@gmail.com,mrxsohib@gmail.com,Info@kliqkmedia.com,suvranilkaran1234@gmail.com,collabcontact424@gmail.com,creativeclasssarika@gmail.com,manojdeybusiness@gmail.com,djswayindia@gmail.com,harsharichhariya.hr@gmail.com,fashion.nas31@gmail.com,tannu914ydv@gmail.com,princekrgsbtc@gmail.com,shaliniyadav446475@gmail.com,muktopakhi.officials@gmail.com,foodfounder2021@gmail.com,bboys08718@gmail.com,mohitsainis102@gamil.com,safikali646@gmail.com,collab.alfesh@gmail.com,selvammalaiyandi775@gmail.com,shidarthghanghav3927@gmail.com,yashkhidake001@gmail.com,jordansandhuofficial271@gmail.com,pyarpesak@gmail.com,vivantyagi343@gmail.com,akashmusaleask@gmail.com,afzalyasmineofficial@gmail.com,kanakofficial760@gmail.com,mddilshad70911724@gmail.com,anshkukreja8@gmail.com,thestressfreeindia@gmail.com,teamritubhagal@gmail.com,saikutty1991@gmail.com,premsagar7900@gmail.com,saudiexpatriates@gmail.com,sk4973794@gmail.com,crownsteelfabricating@gmail.com,rajasahini040@gmail.com,querieswithkiran@gmail.com,writerdeepaksharma6789@gmail.com,pratibimbalive@gmail.com,rahulyz273@gmail.com,panku.bhakar@gmail.com,kumarp33873@gmail.com,anshrajput3113@gmail.com,happyhappyraikoti1992@gmail.com,jhaisshu@gmail.com,pandeyjibusiness@gmail.com,gurgainnisha326@gmail.com,aliayyub504@gmail.com,rathourrajni97@gmail.com,pri.raj8788@gmail.com,sk6159463@gmail.com,swankitofficial@gmail.com,shiprameena134@gmail.com,raseessalmani7@gmail.com,abhisheklodhi9675@gmail.com,sagarmeen7976@gmail.com,Kamalsingh29@yahoo.com,collabwithparas@gmail.com,shannomauryaofficial@gmail.com,contact@anjumor.com,kamleshmishra928@gmail.com,bongpuja699@gmail.com,akashrana.info@gmail.com,k7tamilnews@gmail.com,info@sachkhandnanakdham.com,pzyt0248@gmail.com,manaslifecoach@gmail.com,basit786creator@gmail.com,hello@ujjalbarman.com,jiyavlogs826@gmail.com,singer.kousalya@gmail.com,Abraz@pranimedia.com,vik5264689@gmail.com,collab.wini@gmail.com,officialnongrasushant@gmail.com,priyankaverma8175078@gmail.com,neeraj.kumar6396514423@gmail.com,seedhathok@gmail.com,g.vickneswaran@gmail.com,sarikadevrukhkar2129@gmail.com,arabictalks003@gmail.com,mailtonykakkar@gmail.com,itsrajidboy@gmail.com,rahul.raider09@gmail.com,partnerships@mentalaspect.net,rajurampatel37@gmail.com,prasantabiswas7000@gmail.com,taniiiteam@gmail.com,businesssuraj550@gmail.com,rk054193@gmail.com,bunnyzaibuofficial@gmail.com,asadriyaaz@gmail.com,5157pavanj@gmail.com,physionishant2383@gmail.com,team.rb1205@gmail.com,Anjali.tatrari21@gmail.com,timesapplaud@gmail.com,mabu46sherif@gmail.com,roopapaswan786@gmail.com,Sahajduggal151@gmail.com,hemantjabiya8@gmail.com,Sandeepraj.raj72@gmail.com,jonshimeena2@gmail.com,artistsalinashelly@gmail.com,bilotia615@gmail.com,varinderbrar40@gmail.com,newsmates3@gmail.com,singhremo326@gmail.com,mugdha24work@gmail.com,Alamzaid296@gmail.com,kkidd9521@gmail.com,fizavlogs15@gmail.com,prankcreazy1@gmail.com,rdmediacall87@gmail.com,swadpatna@gmail.com,shalinisharmamani@gmail.com,csweta777@gmail.com,maganji492@gmail.com,vivekonpoint@outlook.com,hari@kkhsmedia.com,bakkubadmash@gmail.com,billhawqman@gmail.com,renuchauhan01794@gmail.com,bhanavseganeshh@gmail.com,Maskboypromo@gmail.com,bablumajumdar96@gmail.com,cosmosboii00@gmail.com,manish.agrrawal@gmail.com,ajitprasad50509@gmail.com,arora.harish88@gmail.com,gulamgulamnabi@gmail.com,kajalmaurya000@gmail.com,amanmathurshayar3@gmail.com,kashmirtrendsnewsofficial@gmail.com,prempaswan88021@gmail.com,yadavashuahiran@gmail.com,tanishkapur.vs@gmail.com,aranyajseed@gmail.com,vampireshalini1@gmail.com,newsain05@gmail.com,grewagrewalp751@gmail.com,canadatelevison@gmail.com,innocentrohiitt1@gmail.com,jayakeralachry@gmail.com,ved847757@gmail.com,theyouth2u@gmail.com,amarnishad53190@gmail.com,Sanjayroy131.srp@gmail.com,khabarwalebhai@gmail.com,amishapoonia1@gmail.com,deephomesjaipur@gmail.com,firdoskhan7@gmail.com,livebharatofficial@gmail.com,shamedia555@gmail.com,aniirvinhya@gmail.com,ma1052606@gmail.com,businessquries555@gmail.com,satishshroff1122@gmail.com,kannada@oneindia.co.in,priyanka776jaat@gmail.com,dharmeshkaneriya8@gmail.com,kristen.john@clout.pocketaces.in,anukumari824141@gmail.com,omprakashjyotish29@gmail.com,nehanaveendahiya89@gmail.com,gstprank27@gmail.com,manishkatta1992@gmail.com,bolkaliya1@gmail.com,mdyakub6204@gmail.com,devdev022888@gmail.com,amigamingbusiness@gmail.com,liyakat.risia@gmail.com,vg805907@gmail.com,teambala08@gmail.com,udayindiaonline@gmail.com,satyamgaur19963@gmail.com,kingsstory19@gmail.com,indrapankaj1986@gmail.com,vikashkumar175191611@gmail.com,teammankirtaulakh@gmail.com,rittikanand189@gmail.com,rameshforbusiness@gmail.com,rozitrana31@gmail.com,mahimobiles@gmail.com,betterenglishwithfaraz@gmail.com,akashyaar115@gmail.com,priyankanavyasharma@gmail.com,ritikprank2713@gmail.com,yjaya0993@gmail.com,ashwani9987745@gmail.com,memelord@dankmeme.com,upscmatters127@gmail.com,rohitsamota8290@gmail.com,traffymediaagency@gmail.com,jayvijay820@gmail.com,sunilrajbhar7203@gmail.com,nubtofficial32@gmail.com,gulzaarchhaniwalateam@gmail.com,royalquinn.official@gmail.com,vlogerrajuravi@gmail.com,matinpatel236@gmail.com,shahinaansari647@gmail.com,deepikat086@gmail.com,animespotlight.in@gmail.com,shilpa.karishma8002@gmail.com,sunnybramhane07@gmail.com,info.pagalkhana@gmail.com,humanityyouthcouragehyc@gmail.com,thakurveeru136@gmail.com,englishclasses748@gmail.com,mrvivekpatil50@gmail.com,tanucreatorcolleb@gmail.com,madhukundur@gmail.com,talkwithabhishekthakur@gmail.com,sheriffanujsingh@gmail.com,myadsmedia7088@gmail.com,3587365@gmail.com,Khapsd543@gmail.com,business@rawtalks.in,aadilaslam2025@gmail.com,mirzafiroz7890@gmail.com,jyotikratika01@gmail.com,sainiishu7876@gmail.com,jyotikratika01@gmail.com,surajmani99@gmail.com,gautamchandaliya525@gmail.com,muhammadyusuf1198995@gmail.com,Hypeloud@gmail.com,chiragchaudhary2897@gmail.com,businesswithjaypal@gmail.com,kumarkapilchoudhary@gmail.com,ajayrishav111@gmail.com,aryankumar02022002@gmail.com,jitendrakumar3713@gmail.com,myy857743@gmail.com,shreyanshyadav937@gmail.com,manishgurjar81297@gmail.com,spsureshthakorking@gmail.com,nkbbk1995@gmail.com,anshkarnamco@gmail.com,techpayas@gmail.com,indusood@gmail.com,ihimanshusoni.actor@gmail.com,kaif000f@gmail.com,dhadkanmusicstudio@gmail.com,storyluxofficial@gmail.com,poonamt2220@gmail.com,teamjyotitripathi@gmail.com,babymilo.collab@gmail.com,baldevthanvi8619@gmail.com,madhuripawarofficial@gmail.com,prabhjeetghuman1@gmail.com,kumar901095@gmail.com,spstudio.hr@gmail.com,ritikcrown00@gmail.com,amiteshpandey102@gmail.com,shanayaroyofficial@gmail.com,roysiuli58@gmail.com,pathakjivlogs68@gmail.com,lkygrg2355@gmail.com,vikrantkirgtalent@gmail.com,sandeep23406@gmail.com,priyamedia121@gmail.com,mayantilangerofficial@gmail.com,charitraloeeroju@gmail.com,business.aanaya@gmail.com,jisikumar99313935@gmail.com,pradeepluonline@gmail.com,saurabhrathorebusiness@gmail.com,kuldeep95693232@gmail.com,arshifatimakhan1987@gmail.com,fbikfbabaji@gmail.com,brandenquiries.kanak@gmail.com,sambabu52ss@gmail.com,navikgangaram@gmail.com,gardencleaning123@gmail.com,champianbosses@gmail.com,angaralaleditor26@gmail.com,impoojaabisht@gmail.com,ravikumarsharma7292@gmail.com,br2096388@gmail.com,kram188386@gmail.com,johnsonengleng935@gmail.com,vm2018487@gmail.com,arkestavideos69@gmail.com,ceo@movieworldentertainments.com,kumarnishada381@gmail.com,sheelay81advo@gmail.com,contact.designlovers@gmail.com,macrodiscovery@gmail.com,kumkumaaa@gmail.com,limbualif@gmail.com,kingofbollywood7786@gmail.com,rs5453851@gmail.com,sonu2638@gmail.com,amanpandit815@gmail.com,support@onlinebandhej.com,chouhanranju212@gmail.com,wittys.connect@gmail.com,shivamarora1221@gmail.com,mranit593@gmail.com,tnasrinjuli@gmal.com,sadhanasaptahik@gmail.com,kandarilaxmi198@gmail.com,sauravsumam88040@gmail.com,rockingbrothers9555@gmail.com,abhishekmahaur1@gmail.com,sumitmedical12@gmail.com,media.vk7877@gmail.com,atmbaba001@gmail.com,naturexplore03@gmail.com,mdzeeshankhan305722@gmail.com,rkviralfunnymoment@gmail.com,mukulkhesari@gmail.com,tapasbagd5@gmail.com,nationalpillarofficial@gmail.com,mgmt.jeetu@outlook.com,bcsnews247@gmail.com,vikasmahala210@gmail.com,Booksforaspirants@gmail.com,fwsbharat@yahoo.com,safro619@gmail.com,shahnawaz8430@gmail.com,speednewskannada2020@gmail.com,aisweetytoon@gmail.com,tannumobile123@gmail.com,gopalyadavneelu@gmail.com,shaluy9090@gmail.com,ptvresponse@gmail.com,ribadiyaabhishek@gmail.com,timeshimachal21@gmail.com,curtainraisers4@gmail.com,weareteejay@gmail.com,office@chaikreative.com,rishabhsuranamarketanalyst@gmail.com,ayurvedictreatment88@gmail.com,prabhathote1966@gmail.com,contact@charmingscience.com,ankitkeshri8676@gmail.com,hello@uthtimes.com,anmolbeautyrecipes@gmail.com,pintubiswas20.05.1992@gmail.com,meenasanjay5945@gmail.com";

	$emails = array_map('trim', explode(',',$emails));
	$mailUser = influencer_entry::query()
		->select('id','name', 'email')
		// ->where('mail_send', 0)
		// ->limit($limit)
		->whereIn('email',$emails)
		->where('is_valid_email',1)
		->where('form_submited',0)
		->orderBy('id', 'asc')
		->get();

		// echo '<pre>';
		// print_r($mailUser);
		// exit;

		$subject = 'Your Profile Has Been Shortlisted for This Month\'s Campaign';


		foreach ($mailUser as $user) {
				$username = explode('@',$user['email']);
				Mail::send('admin.emails.tempCronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($user, $subject) {
					$message
						// ->to(config('mail.from.address'))
						->bcc(strtolower(str_replace(' ', '', trim($user['email']))))
						->subject($subject)
						// ->from(config('mail.from.address'), config('mail.from.name'));
						->from(config('mail.from.address'));
				});
				Log::info('Email send : ', [
					'user_id' => $user['id'],
					'email' => $user['email']
				]);

				influencer_entry::where('email', $user['email'])->update([
					'mail_send'    => DB::raw('mail_send + 1'),
					'mailing_date' => now(),
				]);

				Log::info('Mail updated successfully to:', [
					'user_id' => $user['id'],
					'email' => $user['email'],
				]);
		}
		exit('mail send successfully...');

	}

    public function conditionalMailSend(){
        // $calculatedDate = now()->subDays(1)->toDateString();
        // $emailFronInfluencerSendMail = InfluencerEntrySendMail::select('user_id','mail_send_date')->get();
        // foreach ($emailFronInfluencerSendMail as $record) {
        //     $updated = influencer_entry::where('id', $record->user_id)
        //         ->update([
        //             'mailing_date' => $record->mail_send_date
        //         ]);
        // }
        // if($updated){
        //     return response()->json("mailing_date updated successfully");
        // }

        $daysFrequency = [1,3,5,7,10,15,21,30];
        $allInfluencers = [];
        $dayFound = [];
        $isTransfered = false;
        $count = 0;
        $alreadyTransfered = InfluencerEntrySendMail::whereDate('created_at', today())->get()->toArray();
        if($alreadyTransfered == null){
            foreach($daysFrequency as $day){
                $calculatedDate = now()->subDays($day)->toDateString();
                $influencers = influencer_entry::distinct()->where('mailing_date','LIKE' ,"%{$calculatedDate}%")
                ->where('is_valid_email','=',1)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->where('email', 'NOT LIKE', '%dummy%')
                ->where('form_submited', 0)
                ->select('name','email','id')
                ->get()
                ->unique('email')
                ->values()
                ->toArray();
                // dd($influencers);
                $dayFound[] = $calculatedDate;
                if(count($influencers) == 0){
                    $allInfluencers[$day] = "No influencer Found";
                }else{
                    $allInfluencers[$day] = $influencers;
                    foreach ($influencers as $influencer) {
                        InfluencerEntrySendMail::create([
                            'day'            => $day,
                            'user_id'        => $influencer['id'],
                            'name'          => $influencer['name'],
                            'email'          => $influencer['email'],
                            'mail_send'      => 0,
                            'mail_send_date' => now(),
                        ]);
                    }
                    $isTransfered = true;
                }
                $count = count($allInfluencers);
            }
            $data = ["total" => $count,"day" => $dayFound,"transfered to table"=>$isTransfered,"influencers" => $allInfluencers];
            return response()->json($data);
        }else{
            $data = "You have already hitted this URL today ".now();
            return response()->json($data);
        }
    }

    private function testMailSend($subject){


		// $email = "vishalsingh@rglabs.net";
		// $email = "contact.traderspot@gmail.com";
		$email = "influencerhai@gmail.com";
		// $email = "forward.influencerhai@gmail.com";
		$username = explode('@',$email);
		Mail::send('admin.emails.cronMailNotify', ['name' => ($user['name'] ?? $username[0])], function ($message) use ($email, $subject){
		$message
				// ->to(config('mail.from.address'))
				->bcc(strtolower(str_replace(' ', '', trim($email))))
				->subject($subject)
				->from(config('mail.from.address'),config('mail.from.name'));
		});
		Log::info('Mail function called at: '.$email);
		exit('Jai shree ram');



    }
}