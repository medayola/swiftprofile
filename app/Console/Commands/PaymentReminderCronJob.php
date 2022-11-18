<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;
use Mail;
use App\Admin;
use App\User;
use App\Packages;
use App\Orders;
use App\OrderDetails;
use App\Calender;
use App\PaymentReminder;
//use App\PaymentReminder;
use App\PaymentReminderDetails;
use App\Mail\PaymentReminderMail;

class PaymentReminderCronJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payment:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $count = PaymentReminder::join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->where('payment_reminder.status', 'active')->where('payment_reminder_details.status', 'pending')->count();
        $per = (10 / 100) * $count;

        if ($per < 1) {
            $msgs = PaymentReminder::join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->select('payment_reminder.title', 'payment_reminder.payment_reminder_id', 'payment_reminder_details.p_r_id', 'payment_reminder_details.package_id', 'payment_reminder_details.calender_id', 'payment_reminder_details.order_id', 'payment_reminder_details.user_id', 'payment_reminder_details.msg')->where('payment_reminder.status', 'active')->where('payment_reminder_details.status', 'pending')->get();
            //Start
            foreach ($msgs as $msg) {
                $user = User::find($msg->user_id);

                $title = str_replace('_', ' ', $msg->title);

                $check = PaymentReminder::join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->where('payment_reminder.status', 'active')->where('payment_reminder_details.status', 'pending')->where('payment_reminder_details.p_r_id', $msg->p_r_id)->count();

                if ($check == 1) {
                    Mail::to($user->email, $user->name)->send(new PaymentReminderMail($title, $msg->msg));
                    PaymentReminderDetails::where('p_r_id', $msg->p_r_id)->where('package_id', $msg->package_id)->where('calender_id', $msg->calender_id)->where('order_id', $msg->order_id)->where('user_id', $msg->user_id)->update(['status' => 'sent']);
                    PaymentReminder::where('payment_reminder_id', $msg->p_r_id)->update(['status' => 'finished']);
                } else {
                    Mail::to($user->email, $user->name)->send(new PaymentReminderMail($title, $msg->msg));
                    PaymentReminderDetails::where('p_r_id', $msg->p_r_id)->where('package_id', $msg->package_id)->where('calender_id', $msg->calender_id)->where('order_id', $msg->order_id)->where('user_id', $msg->user_id)->update(['status' => 'sent']);
                }
            } //End
        } else if ($count == 0) {
            //echo 'is empty';
        } else {

            $msgs = PaymentReminder::join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->select('payment_reminder.title', 'payment_reminder.payment_reminder_id', 'payment_reminder_details.p_r_id', 'payment_reminder_details.package_id', 'payment_reminder_details.calender_id', 'payment_reminder_details.order_id', 'payment_reminder_details.user_id', 'payment_reminder_details.msg')->where('payment_reminder.status', 'active')->where('payment_reminder_details.status', 'pending')->limit($per)->get();
            //Start
            foreach ($msgs as $msg) {
                $user = User::find($msg->user_id);

                $title = str_replace('_', ' ', $msg->title);

                $check = PaymentReminder::join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->where('payment_reminder.status', 'active')->where('payment_reminder_details.status', 'pending')->where('payment_reminder_details.p_r_id', $msg->p_r_id)->count();

                if ($check == 1) {
                    Mail::to($user->email, $user->name)->send(new PaymentReminderMail($title, $msg->msg));
                    PaymentReminderDetails::where('p_r_id', $msg->p_r_id)->where('package_id', $msg->package_id)->where('calender_id', $msg->calender_id)->where('order_id', $msg->order_id)->where('user_id', $msg->user_id)->update(['status' => 'sent']);
                    PaymentReminder::where('payment_reminder_id', $msg->p_r_id)->update(['status' => 'finished']);
                } else {
                    Mail::to($user->email, $user->name)->send(new PaymentReminderMail($title, $msg->msg));
                    PaymentReminderDetails::where('p_r_id', $msg->p_r_id)->where('package_id', $msg->package_id)->where('calender_id', $msg->calender_id)->where('order_id', $msg->order_id)->where('user_id', $msg->user_id)->update(['status' => 'sent']);
                }
            } //End
        }
    }
}