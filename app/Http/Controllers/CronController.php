<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Api;
use Illuminate\Support\Carbon;
use App\Models\Agenda;

class CronController extends Controller
{
    private function sendTelegram($message)
    {
        $telegram = new Api('8126177348:AAG36DlX_WwTSZF7wIMfvVR8ytxeMquXJSg');


        $response = $telegram->sendMessage([
            'chat_id' => '487930753',
            'text' => $message
        ]);
    }

    public function sendDailyReminder()
    {
        $agenda = Agenda::where('date', '>=', Carbon::today())
            ->where('status', 1)
            ->orderBy("date", "asc")
            ->get();

        $message = "";

        if ($agenda->isEmpty()) {
            $message = "✅ Tidak ada agenda untuk hari ini atau mendatang.";
            $this->sendTelegram($message);
        }


        foreach ($agenda as $item) {
            $message .= "✅ *Agenda " . Carbon::parse($item->date)->format('d M Y') . "* - " . $item->title .  "\n";
        }

        $this->sendTelegram($message);
    }

    public function syncData()
    {
        //update data agenda yang kurang dari tanggal hari ini menjadi non aktif
        Agenda::where('date', '<', Carbon::today())
            ->where('status', 1)
            ->update(['status' => 0]);

        //return json success
        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disinkronisasi.'
        ]);
    }
}
