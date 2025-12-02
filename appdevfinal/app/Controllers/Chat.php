<?php

namespace App\Controllers;

use App\Models\MessageModel;

class Chat extends BaseController
{
    protected $messageModel;
    
    public function __construct()
    {
        $this->messageModel = new MessageModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        // Allow access if either admin or user is logged in
        if (!session()->get('admin_logged_in') && !session()->get('user_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        return view('chat');
    }
    
    public function load()
    {
        // Get messages from database
        $messages = $this->messageModel->orderBy('created_at', 'DESC')
                                      ->findAll(50); // Get last 50 messages
        
        // Format response
        $formattedMessages = [];
        foreach ($messages as $message) {
            $formattedMessages[] = [
                'sender' => $message['sender'],
                'message' => $message['message'],
                'file' => $message['file'],
                'created_at' => date('H:i', strtotime($message['created_at']))
            ];
        }
        
        // Reverse to show oldest first
        $formattedMessages = array_reverse($formattedMessages);
        
        return $this->response->setJSON($formattedMessages);
    }

    /**
     * Return combined chat messages and uploaded files, sorted by timestamp
     */
    public function combined()
    {
        // Get messages from database
        $messages = $this->messageModel->orderBy('created_at', 'ASC')
                                      ->findAll();

        $chatLines = [];
        $dbFiles = [];
        foreach ($messages as $m) {
            $ts = 0;
            if (!empty($m['created_at'])) {
                $dt = \DateTime::createFromFormat('Y-m-d H:i:s', $m['created_at']);
                if ($dt) {
                    $ts = (float)$dt->format('U');
                } else {
                    $ts = strtotime($m['created_at']);
                }
            }

            // If this DB message has an associated file, treat it as an upload entry
            if (!empty($m['file'])) {
                $dbFiles[] = $m['file'];
                $chatLines[] = [
                    'type' => 'upload',
                    'file' => $m['file'],
                    'timestamp' => $ts,
                    'uploader' => $m['sender'],
                    'meta' => [] ,
                ];
            } else {
                $chatLines[] = [
                    'type' => 'chat',
                    'sender' => $m['sender'],
                    'message' => $m['message'],
                    'timestamp' => $ts,
                    'created_at' => date('H:i', strtotime($m['created_at']))
                ];
            }
        }

        // Load uploads metadata and files from public uploads so they're accessible to other admins
        $uploadsDir = FCPATH . 'uploads/chat/';
        $uploadsMetaFile = $uploadsDir . 'uploads_meta.json';
        $meta = [];
        if (is_file($uploadsMetaFile)) {
            $meta = json_decode(file_get_contents($uploadsMetaFile), true);
            if (!is_array($meta)) $meta = [];
        }

        $uploadMessages = [];
        if (is_dir($uploadsDir)) {
            $files = array_diff(scandir($uploadsDir), ['.', '..']);
            foreach ($files as $file) {
                // Skip meta file itself
                if ($file === basename($uploadsMetaFile)) continue;
                // Skip files already present in DB (they're represented via DB messages)
                if (in_array($file, $dbFiles, true)) continue;

                $time = $meta[$file]['time'] ?? null;
                $timestamp = $time ? (
                    \DateTime::createFromFormat('Y-m-d H:i:s.u', $time) ? (float)\DateTime::createFromFormat('Y-m-d H:i:s.u', $time)->format('U.u') : strtotime($time)
                ) : filemtime($uploadsDir . $file);

                $uploader = $meta[$file]['uploader'] ?? 'unknown';

                // Try to infer uploader from chatLines if unknown
                if ($uploader === 'unknown') {
                    $latestTime = 0;
                    $earliestAfterTime = PHP_INT_MAX;
                    $earliestAfterName = '';
                    foreach ($chatLines as $chat) {
                        if (($chat['timestamp'] ?? 0) <= $timestamp && ($chat['timestamp'] ?? 0) > $latestTime) {
                            $latestTime = $chat['timestamp'];
                            $uploader = $chat['sender'] ?? $uploader;
                        }
                        if (($chat['timestamp'] ?? 0) > $timestamp && ($chat['timestamp'] ?? 0) < $earliestAfterTime) {
                            $earliestAfterTime = $chat['timestamp'];
                            $earliestAfterName = $chat['sender'] ?? $earliestAfterName;
                        }
                    }
                    if ($uploader === 'unknown' && $earliestAfterName !== '') {
                        $uploader = $earliestAfterName;
                    }
                }

                $uploadMessages[] = [
                    'type' => 'upload',
                    'file' => $file,
                    'timestamp' => (float)$timestamp,
                    'uploader' => $uploader,
                    'meta' => $meta[$file] ?? []
                ];
            }
        }

        // Combine and sort
        $combined = array_merge($chatLines, $uploadMessages);
        usort($combined, function ($a, $b) {
            return $a['timestamp'] <=> $b['timestamp'];
        });

        // Include last cleared timestamp in response header (if present)
        $cleared = '';
        try {
            $file = WRITEPATH . 'chat_last_cleared.txt';
            if (is_file($file)) {
                $cleared = trim(file_get_contents($file));
            }
        } catch (\Throwable $e) {
            $cleared = '';
        }

        if ($cleared !== '') {
            return $this->response->setHeader('X-Chat-Cleared-At', $cleared)->setJSON($combined);
        }

        return $this->response->setJSON($combined);
    }
    
    public function send()
    {
        $sender = session()->get('admin_username') ?? session()->get('user_username') ?? 'Guest';
        $message = $this->request->getPost('message');
        $file = $this->request->getFile('file');
        
        $fileName = null;
        
        // Handle file upload: save using original filename (sanitized) into public/uploads/chat
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/chat/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Use original client filename, sanitize it
            $originalName = $file->getClientName();
            $safeName = preg_replace('/[^A-Za-z0-9_\-\. ]+/', '_', basename($originalName));

            // Avoid overwriting existing files: append suffix if needed
            $base = pathinfo($safeName, PATHINFO_FILENAME);
            $ext = pathinfo($safeName, PATHINFO_EXTENSION);
            $candidate = $safeName;
            $i = 1;
            while (is_file($uploadPath . $candidate)) {
                $candidate = $base . '-' . $i . ($ext ? '.' . $ext : '');
                $i++;
            }

            if ($file->move($uploadPath, $candidate)) {
                $fileName = $candidate;
            } else {
                return $this->response->setJSON(['success' => false, 'error' => 'Failed to move uploaded file']);
            }
        }
        
        // Save to database
        $data = [
            'sender' => $sender,
            'message' => $message ?: '',
            'file' => $fileName,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $this->messageModel->insert($data);
        // If file uploaded, update uploads_meta.json with uploader and timestamp (stored next to files)
        if ($fileName) {
            $uploadsDir = FCPATH . 'uploads/chat/';
            $metaFile = $uploadsDir . 'uploads_meta.json';
            $meta = [];
            if (is_file($metaFile)) {
                $meta = json_decode(file_get_contents($metaFile), true);
                if (!is_array($meta)) $meta = [];
            }

            $time = (new \DateTime())->format('Y-m-d H:i:s.u');
            $meta[$fileName] = [
                'uploader' => $sender,
                'time' => $time,
            ];

            file_put_contents($metaFile, json_encode($meta));
        }

        return $this->response->setJSON(['success' => true]);
    }
    
    public function delete()
    {
        $password = $this->request->getPost('secret');
        
        // Verify admin password (you should implement proper validation)
        $adminModel = new \App\Models\AdminModel();
        $admin = $adminModel->where('username', session()->get('admin_username'))->first();
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Delete all messages
            $this->messageModel->truncate();
            
            // Also delete uploaded files from public uploads
            $uploadPath = FCPATH . 'uploads/chat/';
            if (is_dir($uploadPath)) {
                $files = glob($uploadPath . '*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
            }
            
            // Record cleared timestamp so polling clients can detect change
            try {
                if (!is_dir(WRITEPATH)) {
                    @mkdir(WRITEPATH, 0755, true);
                }
                $ts = (string) microtime(true);
                file_put_contents(WRITEPATH . 'chat_last_cleared.txt', $ts);
            } catch (\Throwable $e) {
                // ignore write failures
            }

            return $this->response->setJSON(['success' => true]);
        }
        
        return $this->response->setJSON(['success' => false, 'error' => 'Invalid password']);
    }
}