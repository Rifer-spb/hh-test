<?php

namespace console\commands;

use Yii;
use consik\yii2websocket\events\WSClientEvent;
use consik\yii2websocket\events\WSClientMessageEvent;
use consik\yii2websocket\WebSocketServer;
use Ratchet\ConnectionInterface;

class SoketServer extends WebSocketServer
{
    
    public function init()
    {
        parent::init();

        $this->on(self::EVENT_CLIENT_CONNECTED, function(WSClientEvent $e) {
            $e->client->name = null;
        });
    }

    protected function getCommand(ConnectionInterface $from, $msg)
    {
        $request = json_decode($msg, true);
        return !empty($request['action']) ? $request['action'] : parent::getCommand($from, $msg);
    }

    public function commandCall(ConnectionInterface $client, $msg)
    {        
        $request = json_decode($msg, true);
        foreach ($this->clients as $chatClient) {
            $chatClient->send( json_encode([
                'type' => 'call',
                'from' => 'awdawd',
                'message' => 'awdawd'
            ]) );
        }

        $result['message'] = 'Enter message';

        //$client->send( json_encode($result));
    }
            
}
