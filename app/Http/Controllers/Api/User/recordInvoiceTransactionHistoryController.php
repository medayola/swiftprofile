<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Orders;
use App\OrderDetails;
use App\Transactions;

class recordInvoiceTransactionHistoryController extends Controller
{
    //

    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        # By default we are using here auth:api middleware
        $this->middleware('auth:api');
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */



    public function record()
    {
        $user_id = auth()->user()->id;
        $orders = Orders::orderBy('order_id', 'DESC')->where('order_user_id', $user_id)->get();

        return response()->json(['success' => true, 'data' => $orders], 200);
    }


    public function orderDetails($id)
    {

        $user_id = auth()->user()->id;
        $orders = Orders::where('order_unique_id', $id)->where('order_user_id', $user_id)->get()->first();
        $order_details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('detail_order_id', $id)->where('detail_user_id', $user_id)->get();
        $payments = Transactions::where('tran_order_id', $id)->where('tran_user_id', $user_id)->get();

        return response()->json(['success' => true, 'order' => $orders, 'details' => $order_details, 'payments' => $payments], 200);

    }



    public function transactionHistory()
    {
        $user_id = auth()->user()->id;
        $history = Transactions::where('tran_user_id', $user_id)->get();
        return response()->json(['success' => true, 'data' => $history], 200);

    }



    public function transactionDetails($id)
    {

        $user_id = auth()->user()->id;
        $history = Transactions::where('tran_user_id', $user_id)->where('transaction_id', $id)->get();
        return response()->json(['success' => true, 'data' => $history], 200);
    }



    //
}