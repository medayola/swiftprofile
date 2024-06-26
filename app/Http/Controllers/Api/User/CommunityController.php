<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use File;
use Mail;
use DB;
use Storage;
use App\CommunitySpace;
use App\CommunityFeeds;
use App\CommunityFeedComment;
use App\SpaceMember;
use App\SpaceChat;

class CommunityController extends Controller
{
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

    //Space

    public function create(Request $request)
    {
        $request->validate([
            'file' => 'required|max:2048', // Validate file type and size
            //'file' => 'required|max:10240',
        ]);

        $check_name = CommunitySpace::where('user_id', auth()->user()->id)->where('name', $request->name)->count();

        if ($check_name > 0) {

            return response()->json(['success' => false, 'message' => 'Space name has been taken'], 400);
        }

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $originalName = $file->getClientOriginalName();
        $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

        $newFileName = $request->name . '_' . auth()->user()->id . '.' . $extension;


        if ($extension === 'jpg' || $extension === 'jpeg' || $extension === 'png') {

            $path = Storage::disk('s3')->putFileAs('COMMUNITY_SPACE', $request->file('file'), str_replace(' ', '', $newFileName));
            $path = Storage::disk('s3')->url($path);

            $create = new CommunitySpace;
            $create->user_id = auth()->user()->id;
            $create->image = $path;
            $create->name = $request->name;
            $create->desc = $request->desc;
            $create->code = md5($newFileName);
            $create->status = 'ACTIVE';


            if ($create->save()) {

                $space = new SpaceMember;
                $space->space_id = $create->id;
                $space->space_creator_id = auth()->user()->id;
                $space->space_member_id = auth()->user()->id;
                $space->status = 'ACTIVE';
                $space->save();

                return response()->json(['success' => true, 'message' => 'Created Successfully'], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }


        } else {
            return response()->json(['success' => false, 'message' => 'This app only supports jpeg,png,jpg'], 400);
        }


        ///
    }




    public function join(Request $request)
    {

        $space = CommunitySpace::find($request->space_id);

        if ($space == null) {
            return response()->json(['success' => false, 'message' => 'Space doesnot exists!!'], 400);
        }

        $check = SpaceMember::where('space_id', $request->space_id)->where('space_member_id', auth()->user()->id)->count();

        if ($check > 0) {
            return response()->json(['success' => false, 'message' => 'Space membership already exists!!!'], 400);
        }

        //return response()->json($space);
        $create = new SpaceMember;
        $create->space_id = $request->space_id;
        $create->space_creator_id = $space->user_id;
        $create->space_member_id = auth()->user()->id;
        $create->status = 'ACTIVE';

        if ($create->save()) {
            return response()->json(['success' => true, 'message' => 'Joined Successfully'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

        //
    }






    public function send(Request $request)
    {

        $space = CommunitySpace::find($request->space_id);

        if ($space == null) {
            return response()->json(['success' => false, 'message' => 'Space doesnot exists!!'], 400);
        }

        $check = SpaceMember::where('space_id', $request->space_id)->where('status', 'ACTIVE')->where('space_member_id', auth()->user()->id)->count();

        if ($check < 1) {
            return response()->json(['success' => false, 'message' => 'You are not a member of this community space!'], 400);
        }

        if ($request->message == '') {
            return response()->json(['success' => false, 'message' => 'Message field cannot be empty!'], 400);
        }


        $create = new SpaceChat;
        $create->space_id = $request->space_id;
        $create->space_creator_id = $space->user_id;
        $create->sender_id = auth()->user()->id;
        $create->message = $request->message;
        $create->status = 'ACTIVE';

        if ($create->save()) {
            return response()->json(['success' => true, 'message' => 'Sent Successfully'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }
    }








    public function fetchMessages($id)
    {
        $messages = SpaceChat::orderBy('id', 'DESC')->where('space_id', $id)->where('status', 'ACTIVE')->with(['sender'])->get();
        return response()->json(['success' => true, 'data' => $messages], 200);
    }




    public function editMessage(Request $request)
    {
        $update = SpaceChat::find($request->message_id);

        if ($update == null) {
            return response()->json(['success' => false, 'message' => 'Message doesnot exists!!'], 400);
        }

        if ($update->sender_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }

        if ($request->message == '') {
            return response()->json(['success' => false, 'message' => 'Message field cannot be empty!'], 400);
        }

        $update->message = $request->message;

        if ($update->save()) {

            return response()->json(['success' => true, 'message' => 'Updated Successfully!'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

    }






    public function deleteMessage($id)
    {
        $delete = SpaceChat::find($id);

        if ($delete == null) {
            return response()->json(['success' => false, 'message' => 'Message doesnot exists!!'], 400);
        }

        if ($delete->sender_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }


        if ($delete->delete()) {
            return response()->json(['success' => true, 'message' => 'Deleted Successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }


    }




    public function members($id)
    {
        $members = SpaceMember::orderBy('id', 'ASC')->where('space_id', $id)->where('status', 'ACTIVE')->orWhere('status', 'PENDING')->with(['member'])->get();
        return response()->json(['success' => true, 'data' => $members], 200);

    }




    public function spaceSingle($id)
    {

        $space = CommunitySpace::orderBy('id', 'ASC')->where('id', $id)->with([
            'members' => function ($query) {

                $query->where('status', 'ACTIVE')->orWhere('status', 'PENDING')->with(['member']);
            }
        ])->with([
                    'membershipType' => function ($query) {

                        $query->where('space_member_id', auth()->user()->id);
                    }
                ])->get()->first();

        if ($space->membershipType == null) {
            $space['is_member'] = 0;
        } else {
            if ($space->user_id == auth()->user()->id) {
                $space['is_member'] = 'CREATOR';
            } else {
                $space['is_member'] = 'MEMBER';
            }
        }

        unset($space->membershipType);

        // $space['members_count'] = $space->members->count();
        // unset($space->members);
        return response()->json(['success' => true, 'data' => $space], 200);

    }





    public function myspaces(Request $request)
    {
        $id = auth()->user()->id;
        $myspaces = CommunitySpace::whereHas('membershipType', function ($query) use ($id) {
            $query->where('space_member_id', $id);
        })->orderBy('id', 'DESC')->where('status', 'ACTIVE')->with(['members']);

        if ($request->search) {
            $myspaces->where('name', 'LIKE', "%{$request->search}%");
        }

        $myspaces = $myspaces->paginate(10);

        foreach ($myspaces as $space) {

            $space['members_count'] = $space->members->count();

            unset($space->members);

        }

        return response()->json(['success' => true, 'data' => $myspaces], 200);
    }



    public function spaces(Request $request)
    {
        $id = auth()->user()->id;
        $myspaces = CommunitySpace::whereDoesntHave('membershipType', function ($query) use ($id) {
            $query->where('space_member_id', $id);
        })->orderBy('id', 'DESC')->where('status', 'ACTIVE')->with(['members']);

        if ($request->search) {
            $myspaces->where('name', 'LIKE', "%{$request->search}%");
        }

        $myspaces = $myspaces->paginate(10);

        foreach ($myspaces as $space) {

            $space['members_count'] = $space->members->count();

            unset($space->members);

        }

        return response()->json(['success' => true, 'data' => $myspaces], 200);
    }






    public function editSpace(Request $request)
    {

        if ($request->space_id == '') {
            return response()->json(['success' => false, 'message' => 'Space ID field cannot be empty!'], 400);
        }
        $space = CommunitySpace::find($request->space_id);

        if ($space == null) {
            return response()->json(['success' => false, 'message' => 'Space doesnot exists!!'], 400);
        }

        if ($space->user_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }


        if ($request->file('file') != '') {

            $delete_path = str_replace('https://spbrintvideos.s3.eu-west-1.amazonaws.com/', '', $space->image);
            Storage::disk('s3')->delete($delete_path);
            //


            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $originalName = $file->getClientOriginalName();
            $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

            $newFileName = $request->name . '_' . auth()->user()->id . '.' . $extension;


            if ($extension === 'jpg' || $extension === 'jpeg' || $extension === 'png') {

                $path = Storage::disk('s3')->putFileAs('COMMUNITY_SPACE', $request->file('file'), str_replace(' ', '', $newFileName));
                $path = Storage::disk('s3')->url($path);

                $space->image = $path;

            } else {
                return response()->json(['success' => false, 'message' => 'This app only supports jpeg,png,jpg'], 400);
            }

        }

        if ($request->name != '') {
            $space->name = $request->name;
        }

        if ($request->desc != '') {
            $space->desc = $request->desc;
        }

        if ($space->save()) {
            return response()->json(['success' => true, 'message' => 'Updated Successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }


        //
    }




    public function deleteSpace(Request $request)
    {
        if ($request->space_id == '') {
            return response()->json(['success' => false, 'message' => 'Space ID field cannot be empty!'], 400);
        }
        $space = CommunitySpace::find($request->space_id);

        if ($space == null) {
            return response()->json(['success' => false, 'message' => 'Space doesnot exists!!'], 400);
        }

        if ($space->user_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }



        //chats
//members
        $check_chats = SpaceChat::where('space_id', $request->space_id)->count();
        $check_members = SpaceMember::where('space_id', $request->space_id)->count();

        if ($check_chats > 0) {
            SpaceChat::where('space_id', $request->space_id)->delete();
        }

        if ($check_members > 0) {
            SpaceMember::where('space_id', $request->space_id)->delete();
        }




        if ($space->delete()) {
            return response()->json(['success' => true, 'message' => 'Deleted Successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

    }





    public function leaveSpace(Request $request)
    {
        $member = SpaceMember::where('space_id', $request->space_id)->where('space_member_id', auth()->user()->id)->where('space_creator_id', '!=', auth()->user()->id)->get()->first();
        if ($member == null) {
            return response()->json(['success' => false, 'message' => 'Membership not found!!'], 400);
        }

        if ($member->delete()) {
            return response()->json(['success' => true, 'message' => 'Left Successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }


        //
    }






    public function removeMemberSpace(Request $request)
    {

        $member = SpaceMember::where('space_id', $request->space_id)->where('space_member_id', $request->space_member_id)->where('space_creator_id', auth()->user()->id)->where('space_member_id', '!=', auth()->user()->id)->get()->first();
        if ($member == null) {
            return response()->json(['success' => false, 'message' => 'Membership not found!!'], 400);
        }

        if ($member->delete()) {
            return response()->json(['success' => true, 'message' => 'Removed Successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }
    }












    //Feeds

    public function feedCreate(Request $request)
    {

        $code = $request->post . '' . auth()->user()->id . '' . rand(10, 100);

        $create = new CommunityFeeds;
        $create->user_id = auth()->user()->id;
        $create->post = $request->post;
        $create->code = md5($code);
        $create->status = 'ACTIVE';

        if ($create->save()) {

            return response()->json(['success' => true, 'message' => 'Created Successfully'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }
    }



    public function feed($id)
    {

        $feed = CommunityFeeds::where('id', $id)->with(['creator'])->get()->first();

        return response()->json(['success' => true, 'data' => $feed], 200);
    }



    public function myFeeds(Request $request)
    {

        $myfeeds = CommunityFeeds::orderBy('id', 'DESC')->where('user_id', auth()->user()->id)->where('status', 'ACTIVE')->with(['creator', 'comments']);

        if ($request->search) {
            $myfeeds->where('post', 'LIKE', "%{$request->search}%");
        }

        $myfeeds = $myfeeds->paginate(10);

        foreach ($myfeeds as $feed) {

            $feed['comment_count'] = $feed->comments->count();

            unset($feed->comments);

        }

        return response()->json(['success' => true, 'data' => $myfeeds], 200);

        //

    }



    public function feeds(Request $request)
    {

        $feeds = CommunityFeeds::orderBy('id', 'DESC')->where('status', 'ACTIVE')->with(['creator', 'comments']);

        if ($request->search) {
            $feeds->where('post', 'LIKE', "%{$request->search}%");
        }

        $feeds = $feeds->paginate(10);

        foreach ($feeds as $feed) {

            $feed['comment_count'] = $feed->comments->count();

            unset($feed->comments);

        }

        return response()->json(['success' => true, 'data' => $feeds], 200);

        //

    }




    public function editFeed(Request $request)
    {

        if ($request->feed_id == '') {

            return response()->json(['success' => false, 'message' => 'Feed ID is required!'], 400);
        }



        if ($request->post == '') {

            return response()->json(['success' => false, 'message' => 'Post is required!'], 400);
        }


        $update = CommunityFeeds::find($request->feed_id);

        if ($update->user_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }

        $update->post = $request->post;


        if ($update->save()) {

            return response()->json(['success' => true, 'message' => 'Updated Successfully!'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }




        //
    }



    public function deleteFeed(Request $request)
    {

        if ($request->feed_id == '') {

            return response()->json(['success' => false, 'message' => 'Feed ID is required!'], 400);
        }


        $delete = CommunityFeeds::find($request->feed_id);

        if ($delete->user_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }


        $check_comments = CommunityFeedComment::where('feed_id', $request->feed_id)->count();

        if ($check_comments > 0) {
            CommunityFeedComment::where('feed_id', $request->feed_id)->delete();
        }


        if ($delete->delete()) {

            return response()->json(['success' => true, 'message' => 'Deleted Successfully!'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }



        //
    }




    //Feed comment


    public function reply(Request $request)
    {


        if ($request->feed_id == '') {

            return response()->json(['success' => false, 'message' => 'Feed ID is required!'], 400);
        }


        if ($request->comment == '') {

            return response()->json(['success' => false, 'message' => 'Comment is required!'], 400);
        }

        $feed = CommunityFeeds::find($request->feed_id);

        $create = new CommunityFeedComment;
        $create->feed_id = $request->feed_id;
        $create->feed_creator_id = $feed->user_id;
        $create->comment_by_id = auth()->user()->id;
        $create->comment = $request->comment;
        if ($request->comment_parent_id != '') {
            $create->comment_parent_id = $request->comment_parent_id;
        }

        $create->status = 'ACTIVE';


        if ($create->save()) {

            return response()->json(['success' => true, 'message' => 'Created Successfully'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }


        //
    }




    public function editReply(Request $request)
    {

        if ($request->comment_id == '') {

            return response()->json(['success' => false, 'message' => 'Comment ID is required!'], 400);
        }



        if ($request->comment == '') {

            return response()->json(['success' => false, 'message' => 'Comment is required!'], 400);
        }


        $update = CommunityFeedComment::find($request->comment_id);

        if ($update->comment_by_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }

        $update->comment = $request->comment;

        if ($update->save()) {

            return response()->json(['success' => true, 'message' => 'Updated Successfully!'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }





        //
    }





    public function deleteReply(Request $request)
    {

        $delete = CommunityFeedComment::find($request->comment_id);

        if ($delete->comment_by_id != auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Access denied!!'], 400);
        }


        $parent_check = CommunityFeedComment::where('comment_parent_id', $request->comment_id)->where('comment_parent_id', '!=', NULL)->count();

        if ($parent_check > 0) {
            CommunityFeedComment::where('comment_parent_id', $request->comment_id)->where('comment_parent_id', '!=', NULL)->delete();
        }




        if ($delete->delete()) {

            return response()->json(['success' => true, 'message' => 'Deleted Successfully!'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

    }




    public function fetchComments($id)
    {
        $comments = CommunityFeedComment::orderBy('id', 'DESC')->where('status', 'ACTIVE')->where('feed_id', $id)->with(['comment_by', 'nestedcomments'])->paginate(10);

        foreach ($comments as $comment) {

            $comment['nested_comment_count'] = $comment->nestedcomments->count();

            unset($comment->nestedcomments);

        }
        return response()->json(['success' => true, 'data' => $comments], 200);
    }


    public function fetchnestedComments($id)
    {
        $comments = CommunityFeedComment::orderBy('id', 'DESC')->where('status', 'ACTIVE')->where('comment_parent_id', $id)->with(['comment_by'])->paginate(10);
        return response()->json(['success' => true, 'data' => $comments], 200);
    }


    ///
}