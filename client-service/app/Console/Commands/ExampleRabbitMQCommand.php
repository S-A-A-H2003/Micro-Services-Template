<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Exception\AMQPConnectionClosedException;
use PhpAmqpLib\Exception\AMQPTimeoutException;

class ExampleRabbitMQCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'rabbitmq:Example';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Listens';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting RabbitMQ consumer...');
        Log::info('[RabbitMQ] Example consumer starting');

        while (true) {
            $connection = null;
            $channel = null;

            try {
                $connection = new AMQPStreamConnection(
                    env('RABBITMQ_HOST', 'rabbitmq'),
                    5672,
                    env('RABBITMQ_USER', 'guest'),
                    env('RABBITMQ_PASSWORD', 'guest'),
                    '/',
                    false,
                    'AMQPLAIN',
                    null,
                    'en_US',
                    30,
                    30,
                    null,
                    false,
                    0
                );

                $channel = $connection->channel();
                $channel->queue_declare('Example', false, true, false, false);

                $this->info('Waiting for example events...');
                Log::info('[RabbitMQ] Waiting for example events.');

                $callback = function ($msg) {
                    $payload = json_decode($msg->getBody(), true);
                    $message = isset($payload['msg']) ? $payload['msg'] : $msg->getBody();

                    $this->info('[RabbitMQ] Received: '.$message);
                    Log::info('[RabbitMQ] Received message', ['payload' => $payload]);
                };

                $channel->basic_consume('Example', '', false, true, false, false, $callback);

                while ($channel->is_consuming()) {
                    try {
                        $channel->wait(null, false, 30);
                    } catch (AMQPTimeoutException $e) {
                        $this->info('[RabbitMQ] poll timeout, continuing...');
                        Log::info('[RabbitMQ] poll timeout', ['exception' => $e]);
                        continue;
                    }
                }
            } catch (AMQPConnectionClosedException $e) {
                $this->error('[RabbitMQ] connection closed: '.$e->getMessage());
                Log::error('[RabbitMQ] connection closed', ['exception' => $e]);
            } catch (\Exception $e) {
                $this->error('[RabbitMQ] consumer error: '.$e->getMessage());
                Log::error('[RabbitMQ] consumer error', ['exception' => $e]);
            } finally {
                if ($channel && $channel->is_open()) {
                    $channel->close();
                }
                if ($connection && $connection->isConnected()) {
                    $connection->close();
                }
            }

            sleep(5);
        }
    }
}
