<?php
if (!defined('SAGARA_APP')) { http_response_code(403); exit('Forbidden'); }

class FeedbackController extends Controller
{
    public function index(): void
    {
        require_permission('feedback.view');
        $q = trim((string) input('q', ''));
        $total = Feedback::searchCount($q);
        $p = paginate($total, 10);
        $items = Feedback::search($q, $p['perPage'], $p['offset']);
        $this->view('feedback/index', compact('items', 'p', 'q'), 'Masukan Pelanggan');
    }

    public function show($id): void
    {
        require_permission('feedback.view');
        $id = $this->intId($id);
        $item = Feedback::find($id) ?? abort(404);
        if ((int) $item['is_read'] === 0) {
            Feedback::markRead($id);
            $item['is_read'] = 1;
        }
        $this->view('feedback/show', compact('item'), 'Detail Masukan');
    }

    public function delete($id): void
    {
        require_permission('feedback.delete');
        $this->guardPost();
        $id = $this->intId($id);
        Feedback::find($id) ?? abort(404);
        Feedback::delete($id);
        log_activity('feedback.delete', 'Menghapus masukan #' . $id);
        flash('success', 'Masukan berhasil dihapus.');
        redirect('feedback');
    }

    public function store(): void
    {
        $this->guardPost();
        $data = [
            'name'    => trim((string) post('name', '')),
            'email'   => trim((string) post('email', '')),
            'phone'   => trim((string) post('phone', '')),
            'message' => trim((string) post('message', '')),
        ];

        if ($data['name'] === '' || $data['message'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Mohon lengkapi nama, email yang valid, dan pesan Anda.');
            redirect('home');
        }

        $data['name']    = mb_substr($data['name'], 0, 100);
        $data['email']   = mb_substr($data['email'], 0, 150);
        $data['phone']   = mb_substr($data['phone'], 0, 30);
        $data['message'] = mb_substr($data['message'], 0, 1000);

        Feedback::create($data);
        flash('success', 'Terima kasih! Pesan Anda telah kami terima.');
        redirect('home');
    }
}
