<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConversionJobModel;
use App\Models\ConversionFileModel;

class ConversionJobs extends BaseController
{
    protected ConversionJobModel $jobModel;
    protected ConversionFileModel $fileModel;

    public function __construct()
    {
        $this->jobModel  = new ConversionJobModel();
        $this->fileModel = new ConversionFileModel();
    }

    public function index()
    {
        $statusFilter = $this->request->getGet('status');

        $query = $this->jobModel->orderBy('created_at', 'DESC');
        if ($statusFilter && in_array($statusFilter, ['pending', 'processing', 'completed', 'failed', 'expired', 'cancelled'])) {
            $query->where('status', $statusFilter);
        }

        $jobs = $query->findAll(50);

        return view('admin/jobs/index', [
            'meta_title'    => 'Conversion Jobs',
            'jobs'          => $jobs,
            'status_filter' => $statusFilter,
        ]);
    }

    public function view(int $id)
    {
        $job = $this->jobModel->find($id);
        if (!$job) {
            return redirect()->to(base_url('admin/conversion-jobs'))->with('error', 'Job not found.');
        }

        $files = $this->fileModel->where('job_id', $id)->orderBy('file_role', 'ASC')->orderBy('file_order', 'ASC')->findAll();

        return view('admin/jobs/view', [
            'meta_title' => 'Job Details #' . $job['id'],
            'job'        => $job,
            'files'      => $files,
        ]);
    }

    public function delete(int $id)
    {
        $job = $this->jobModel->find($id);
        if ($job) {
            $tmpFileManager = new \App\Libraries\TemporaryFileManager();
            $tmpFileManager->deleteDirectory($tmpFileManager->getInputDir($id));
            $tmpFileManager->deleteDirectory($tmpFileManager->getOutputDir($id));
            $this->jobModel->delete($id);
        }

        return redirect()->to(base_url('admin/conversion-jobs'))->with('success', 'Job deleted successfully.');
    }
}
