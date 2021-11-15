<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\ChatRoom;
use App\Models\GameCharacter;
use App\Models\GameInfo;
use App\Models\OwnCharacter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class ManagementController extends Controller
{
    public function form_select($original, $value, $key)
    {
        $data = [];
        foreach ($original as $t) {
            $data[$t[$value]] = $t[$key];
        }
        return $data;
    }

    public function index() {
        return view('management.index');
    }

    public function all_game_character(Request $request)
    {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $game_characters = GameCharacter::query()->with('CharacterUpMag')->orderBy('en_name')->get();

        $total_records = $game_characters->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.game.character.index', [
            'game_characters' => $game_characters->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function show_game_character($character_name, Request $request)
    {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $game_character = GameCharacter::query()->with('CharacterUpMag')->findOrFail($character_name);
        $own_users =  $game_character->OwnUser;

        $total_records = $own_users->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.game.character.show', [
            'game_character' => $game_character,
            'own_users' => $own_users->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function edit_game_character($character_name)
    {
        $game_character = GameCharacter::query()->with('CharacterUpMag')->findOrFail($character_name);

        return view('management.game.character.edit', [
            'game_character' => $game_character,
        ]);
    }

    public function update_game_character($character_name, Request $request)
    {
        $game_character = GameCharacter::query()->with('CharacterUpMag')->findOrFail($character_name);

        $game_character->update([
            "en_name" => $request->post('en_name'),
            "tc_name" => $request->post('tc_name'),
            "img_file_name" => $request->post('img_file_name'),
            "vitality" => $request->post('vitality'),
            "energy" => $request->post('energy'),
            "resistance" => $request->post('resistance'),
            "charm" => $request->post('charm'),
            "introduction" => $request->post('introduction'),
        ]);

        $game_character->CharacterUpMag->update([
            "vitality" => $request->post('CharacterUpMag')['vitality'],
            "energy" => $request->post('CharacterUpMag')['energy'],
            "resistance" => $request->post('CharacterUpMag')['resistance'],
            "charm" => $request->post('CharacterUpMag')['charm'],
        ]);

        return Redirect::to(route('game-character.show', [$request->post('en_name'), 1]));
    }

    public function create_own_character($character_name, Request $request)
    {
        $name = $request->post('name');

        if (User::query()->where('name', $name)->count()) {
            OwnCharacter::query()->BuildOwnCharacter([
                'username' => $name,
                'character_name' => $character_name
            ]);
        }

        return Redirect::to(route('game-character.show', [$character_name, 1]));
    }

    function all_game_info(Request $request) {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $game_infos = GameInfo::query()->orderByDesc('updated_at')->get();

        $total_records = $game_infos->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.game.info.index', [
            'game_infos' => $game_infos->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    function edit_game_info($name) {
        $game_info = GameInfo::query()->findOrFail($name);
        $own_characters = $game_info->User->OwnCharacter;

        $own_characters = $this->form_select($own_characters, 'en_name', 'tc_name');

        return view('management.game.info.edit', [
            'game_info' => $game_info,
            'own_characters' => $own_characters
        ]);
    }

    function update_game_info($name, Request $request) {
        $game_info = GameInfo::query()->findOrFail($name);

        $game_info->update([
            "nickname" => $request->post('nickname'),
            "use_character" => $request->post('use_character'),
            "popularity" => $request->post('popularity'),
            "reputation" => $request->post('reputation'),
            "max_vitality" => $request->post('max_vitality'),
            "current_vitality" => $request->post('current_vitality'),
            "energy" => $request->post('energy'),
            "resistance" => $request->post('resistance'),
            "charm" => $request->post('charm'),
            "rebirth_counter" => $request->post('rebirth_counter'),
            "graduate" => $request->post('graduate') === 'on',
            "signature" => $request->post('signature'),
            "teetee" => $request->post('teetee'),
        ]);

        return Redirect::to(route('game-info.all', 1));
    }

    function search_game_info(Request $request) {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $name = $request->get('name');
        $game_infos = GameInfo::query()->where('name', 'like', "%$name%")->get();

        $total_records = $game_infos->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.game.info.index', [
            'game_infos' => $game_infos->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function all_user(Request $request)
    {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $users = User::query()->orderByDesc('updated_at')->get();

        $total_records = $users->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.user.index', [
            "users" => $users->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function search_user(Request $request)
    {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $name = $request->get('name');
        $users = User::query()->where('name', 'like', "%$name%")
            ->orderByDesc('updated_at')->get();

        $total_records = $users->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.user.index', [
            "users" => $users->skip($startRow_records)->take($pageRow_records),
            'name' => $name,
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function show_user($id, Request $request)
    {
        $pageRow_records = 10;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $user = User::query()->with('GameInfo')->findOrFail($id);

        $game_info = $user->GameInfo ?? null;
        $own_characters = $user->OwnCharacter ?? null;

        $total_records = $own_characters->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.user.show', [
            "user" => $user,
            "game_info" => $game_info,
            "own_characters" => $own_characters->skip($startRow_records)->take($pageRow_records),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function edit_user($id)
    {
        $user = User::query()->findOrFail($id);

        return view('management.user.edit', [
            'user' => $user,
        ]);
    }

    public function update_user($id, UpdateUserRequest $request)
    {
        $user = User::query()->findOrFail($id);

        if ($request->post('password') === '*********') {
            $user->update([
                'name' => strtolower($request->post('name')),
                'email' => $request->post('email'),
                'email_verified_at' => $request->post('email_verified_at')
            ]);
        } else {
            $user->update([
                'name' => strtolower($request->post('name')),
                'password' => Hash::make($request->post('password')),
                'email' => $request->post('email'),
                'email_verified_at' => $request->post('email_verified_at')
            ]);
        }

        return Redirect::to(route('user.show', [$id, 1]));
    }

    public function all_chat(Request $request) {
        $pageRow_records = 20;
        $num_pages = $request->get('page') ?? 1;
        $startRow_records = ($num_pages - 1) * $pageRow_records;

        $chats = ChatRoom::query()->with('GameInfo')->ChatInfo();

        $total_records = $chats->count();
        $total_pages = ceil($total_records / $pageRow_records);

        return view('management.chat.index', [
            'chats' => $chats->skip($startRow_records)->take($pageRow_records)->get(),
            "total_records" => $total_records,
            "total_pages" => $total_pages,
            "num_pages" => $num_pages
        ]);
    }

    public function show_chat($id) {
        $chat = ChatRoom::query()->ChatInfo()->findOrFail($id);

        return view('management.chat.show', [
            'chat' => $chat,
        ]);
    }

    public function edit_chat($id)
    {
        $chat = ChatRoom::query()->ChatInfo()->findOrFail($id);

        return view('management.chat.edit', [
            'chat' => $chat,
        ]);
    }

    public function update_chat($id, Request $request)
    {
        $chat = ChatRoom::query()->findOrFail($id);

        $chat->update([
            'name' => strtolower($request->post('name')),
            'message' => $request->post('message')
        ]);

        return Redirect::to(route('chat.show', $id));
    }

    public function delete_chat($id)
    {
        ChatRoom::query()->findOrFail($id)->delete();

        return Redirect::to(route('chat.all'));
    }
}
