<?php

use App\Http\Controllers\Admin\CollaborationController as AdminCollaborationController;
use App\Http\Controllers\Admin\CommunityServiceController as AdminCommunityServiceController;
use App\Http\Controllers\Admin\CommunityServiceOutputController as AdminCommunityServiceOutputController;
use App\Http\Controllers\Admin\CommunityServiceProposalController as AdminCommunityServiceProposalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\Admin\OutputController as AdminOutputController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProposalController as AdminProposalController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ResearchController as AdminResearchController;
use App\Http\Controllers\Admin\ResearchProposalController as AdminResearchProposalController;
use App\Http\Controllers\Admin\ReviewRubricController as AdminReviewRubricController;
use App\Http\Controllers\Admin\SchemePeriodController as AdminSchemePeriodController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RoleSwitchController;
use App\Http\Controllers\Dosen\ActivityController as DosenActivityController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\FinalReportController as DosenFinalReportController;
use App\Http\Controllers\Dosen\GuidelineController as DosenGuidelineController;
use App\Http\Controllers\Dosen\MonevController as DosenMonevController;
use App\Http\Controllers\Dosen\MonevProgressController as DosenMonevProgressController;
use App\Http\Controllers\Dosen\ProfileController as DosenProfileController;
use App\Http\Controllers\Dosen\ProposalController as DosenProposalController;
use App\Http\Controllers\Dosen\ProposalProgressController as DosenProposalProgressController;
use App\Http\Controllers\Dosen\ProposalRevisionController as DosenProposalRevisionController;
use App\Http\Controllers\Dosen\PublicationController as DosenPublicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCollaborationController;
use App\Http\Controllers\PublicCommunityServiceCollaborationController;
use App\Http\Controllers\PublicCommunityServiceController;
use App\Http\Controllers\PublicCommunityServiceOutputController;
use App\Http\Controllers\PublicDocumentCenterController;
use App\Http\Controllers\PublicGuidelineController;
use App\Http\Controllers\PublicJournalController;
use App\Http\Controllers\PublicOutputController;
use App\Http\Controllers\PublicResearchController;
use App\Http\Controllers\Reviewer\DashboardController as ReviewerDashboardController;
use App\Http\Controllers\Reviewer\ProposalReviewController as ReviewerProposalReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Portal Publik P3M PKTJ
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Halaman Publik Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/rencana-strategis', [ProfileController::class, 'rencanaStrategis'])->name('rencana-strategis');
    Route::get('/roadmap-penelitian', [ProfileController::class, 'roadmapPenelitian'])->name('roadmap-penelitian');
    Route::get('/visi-misi', [ProfileController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/peneliti', [ProfileController::class, 'peneliti'])->name('peneliti');
    Route::get('/peneliti/{user}', [ProfileController::class, 'showPeneliti'])->name('peneliti.show');
    Route::get('/sdm', [ProfileController::class, 'sdm'])->name('sdm');
});

// Halaman Publik Riset (Kegiatan Penelitian, Luaran Penelitian & Kerjasama)
Route::prefix('riset')->name('riset.')->group(function () {
    Route::get('/penelitian', [PublicResearchController::class, 'index'])->name('penelitian');
    Route::get('/penelitian/{research}/unduh', [PublicResearchController::class, 'downloadReport'])->name('penelitian.unduh');
    Route::get('/luaran', [PublicOutputController::class, 'index'])->name('luaran');
    Route::get('/luaran/{output}/unduh', [PublicOutputController::class, 'downloadFile'])->name('luaran.unduh');
    Route::get('/kerjasama', [PublicCollaborationController::class, 'index'])->name('kerjasama');
    Route::get('/kerjasama/{collaboration}/unduh', [PublicCollaborationController::class, 'downloadDocument'])->name('kerjasama.unduh');
});

// Halaman Publik Pengabdian kepada Masyarakat (PkM)
Route::prefix('pengabdian')->name('pengabdian.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('pengabdian.pkm');
    });
    Route::get('/pkm', [PublicCommunityServiceController::class, 'index'])->name('pkm');
    Route::get('/pkm/{communityService}/unduh', [PublicCommunityServiceController::class, 'downloadReport'])->name('pkm.unduh');
    Route::get('/luaran', [PublicCommunityServiceOutputController::class, 'index'])->name('luaran');
    Route::get('/luaran/{communityServiceOutput}/unduh', [PublicCommunityServiceOutputController::class, 'downloadFile'])->name('luaran.unduh');
    Route::get('/kerjasama', [PublicCommunityServiceCollaborationController::class, 'index'])->name('kerjasama');
    Route::get('/kerjasama/{collaboration}/unduh', [PublicCommunityServiceCollaborationController::class, 'downloadDocument'])->name('kerjasama.unduh');
});

// Pusat Dokumen Terpadu (Renstra, Roadmap, Panduan/Pedoman, & SOP)
Route::get('/pusat-dokumen', [PublicDocumentCenterController::class, 'index'])->name('pusat-dokumen.index');

// Halaman Publik Layanan (Pengalihan ke Pusat Dokumen & Unduh Berkas)
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('layanan.panduan-pedoman');
    });
    Route::get('/panduan-pedoman', [PublicGuidelineController::class, 'index'])->name('panduan-pedoman');
    Route::get('/sop', [PublicGuidelineController::class, 'sop'])->name('sop');
    Route::get('/panduan-pedoman/{document}/unduh', [PublicGuidelineController::class, 'download'])->name('panduan-pedoman.unduh');
});

// Tautan Menu Jurnal (Pengalihan Langsung ke Portal Jurnal OJS PKTJ)
Route::get('/jurnal', [PublicJournalController::class, 'index'])->name('jurnal');

// Unduh Dokumen Publik
Route::get('/dokumen/{document}/unduh', [ProfileController::class, 'downloadDocument'])->name('documents.download');

/*
|--------------------------------------------------------------------------
| Autentikasi SIM P3M
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:15,1')->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::match(['GET', 'POST'], '/switch-role/{role}', [RoleSwitchController::class, 'switch'])->name('role.switch');
});

/*
|--------------------------------------------------------------------------
| Portal Admin P3M (Panel CMS & Manajemen Riset/Pengabdian)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    // Home (Dasbor Utama Admin SIM P3M)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Sub-Menu 1: Modul Penelitian (Siklus Submission s.d. Archive & Penugasan Reviewer)
    Route::prefix('penelitian')->name('penelitian.')->group(function () {
        Route::get('/', [AdminResearchProposalController::class, 'index'])->name('index');
        Route::get('{proposal}/print', [AdminResearchProposalController::class, 'print'])->name('print');
        Route::post('{proposal}/assign-reviewer', [AdminResearchProposalController::class, 'assignReviewer'])->name('assign-reviewer');
        Route::post('{proposal}/decide', [AdminResearchProposalController::class, 'decide'])->name('decide');
        Route::patch('{proposal}/update-status', [AdminResearchProposalController::class, 'updateStatus'])->name('update-status');
        Route::post('{proposal}/archive', [AdminResearchProposalController::class, 'archive'])->name('archive');
        Route::post('{proposal}/restore', [AdminResearchProposalController::class, 'restore'])->name('restore');
    });

    // Sub-Menu 2: Modul Pengabdian kepada Masyarakat (Siklus Submission s.d. Archive & Penugasan Reviewer)
    Route::prefix('pengabdian-masyarakat')->name('pengabdian.')->group(function () {
        Route::get('/', [AdminCommunityServiceProposalController::class, 'index'])->name('index');
        Route::get('{proposal}/print', [AdminCommunityServiceProposalController::class, 'print'])->name('print');
        Route::post('{proposal}/assign-reviewer', [AdminCommunityServiceProposalController::class, 'assignReviewer'])->name('assign-reviewer');
        Route::post('{proposal}/decide', [AdminCommunityServiceProposalController::class, 'decide'])->name('decide');
        Route::patch('{proposal}/update-status', [AdminCommunityServiceProposalController::class, 'updateStatus'])->name('update-status');
        Route::post('{proposal}/archive', [AdminCommunityServiceProposalController::class, 'archive'])->name('archive');
        Route::post('{proposal}/restore', [AdminCommunityServiceProposalController::class, 'restore'])->name('restore');
    });

    // CMS Berita & Pengumuman
    Route::resource('posts', AdminPostController::class);

    // CMS Dokumen Regulasi & SOP
    Route::resource('documents', AdminDocumentController::class)->except(['show']);

    // CMS Data Riset per Prodi & Impor CSV
    Route::post('researches/import', [AdminResearchController::class, 'import'])->name('researches.import');
    Route::resource('researches', AdminResearchController::class)->except(['show']);

    // CMS Luaran Penelitian (Publikasi, HKI, Produk/Jasa)
    Route::resource('outputs', AdminOutputController::class)->except(['show']);

    // CMS Kerjasama Riset & Kemitraan
    Route::resource('collaborations', AdminCollaborationController::class)->except(['show']);

    // CMS Data Pengabdian (PkM) per Prodi & Impor CSV
    Route::post('community-services/import', [AdminCommunityServiceController::class, 'import'])->name('community-services.import');
    Route::resource('community-services', AdminCommunityServiceController::class)->except(['show']);

    // CMS Luaran Pengabdian kepada Masyarakat (PkM) & Impor CSV
    Route::post('community-service-outputs/import', [AdminCommunityServiceOutputController::class, 'import'])->name('community-service-outputs.import');
    Route::resource('community-service-outputs', AdminCommunityServiceOutputController::class)->except(['show']);

    // Manajemen Usulan Proposal & Penugasan Reviewer (Meja Kerja Terpadu)
    Route::get('proposals', [AdminProposalController::class, 'index'])->name('proposals.index');
    Route::get('proposals/{proposal}/print', [AdminProposalController::class, 'print'])->name('proposals.print');
    Route::patch('proposals/{proposal}/status', [AdminProposalController::class, 'updateStatus'])->name('proposals.update-status');
    Route::post('proposals/{proposal}/assign-reviewer', [AdminProposalController::class, 'assignReviewer'])->name('proposals.assign-reviewer');
    Route::post('proposals/{proposal}/decide', [AdminProposalController::class, 'decide'])->name('proposals.decide');
    Route::post('proposals/{proposal}/archive', [AdminProposalController::class, 'archive'])->name('proposals.archive');
    Route::post('proposals/{proposal}/restore', [AdminProposalController::class, 'restore'])->name('proposals.restore');

    // Laporan & Statistik Terpadu Admin
    Route::get('laporan-statistik', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('laporan-statistik/ekspor-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');

    // Manajemen Pengguna & Pengaturan User & Roles (Admin, Reviewer, Peneliti)
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('settings/users', [AdminUserController::class, 'index'])->name('settings.users');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.update-roles');
    Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    // CMS Pengaturan Skema, Plafon Dana, & Periode Hibah
    Route::get('settings/skema-periode', [AdminSchemePeriodController::class, 'index'])->name('settings.schemes-periods.index');
    Route::post('settings/skema', [AdminSchemePeriodController::class, 'storeScheme'])->name('settings.schemes.store');
    Route::put('settings/skema/{grantScheme}', [AdminSchemePeriodController::class, 'updateScheme'])->name('settings.schemes.update');
    Route::patch('settings/skema/{grantScheme}/toggle', [AdminSchemePeriodController::class, 'toggleScheme'])->name('settings.schemes.toggle');
    Route::delete('settings/skema/{grantScheme}', [AdminSchemePeriodController::class, 'destroyScheme'])->name('settings.schemes.destroy');
    Route::post('settings/periode', [AdminSchemePeriodController::class, 'storePeriod'])->name('settings.periods.store');
    Route::put('settings/periode/{grantPeriod}', [AdminSchemePeriodController::class, 'updatePeriod'])->name('settings.periods.update');
    Route::patch('settings/periode/{grantPeriod}/toggle', [AdminSchemePeriodController::class, 'togglePeriod'])->name('settings.periods.toggle');
    Route::delete('settings/periode/{grantPeriod}', [AdminSchemePeriodController::class, 'destroyPeriod'])->name('settings.periods.destroy');

    // CMS Pengaturan Rubrik Penilaian Dinamis
    Route::get('settings/rubrik-penilaian', [AdminReviewRubricController::class, 'index'])->name('settings.rubrics.index');
    Route::put('settings/rubrik-penilaian', [AdminReviewRubricController::class, 'update'])->name('settings.rubrics.update');
    Route::post('settings/rubrik-penilaian/reset', [AdminReviewRubricController::class, 'reset'])->name('settings.rubrics.reset');

    // CMS Pengaturan Beranda & Video Profil
    Route::get('settings/profile', [AdminSettingController::class, 'editProfile'])->name('settings.profile');
    Route::put('settings/profile', [AdminSettingController::class, 'updateProfile'])->name('settings.profile.update');

    // CMS Pengaturan Visi, Misi & Tujuan
    Route::get('settings/visi-misi', [AdminSettingController::class, 'editVisiMisi'])->name('settings.visi-misi');
    Route::put('settings/visi-misi', [AdminSettingController::class, 'updateVisiMisi'])->name('settings.visi-misi.update');

    // CMS Pengaturan Header (Navbar) & Footer
    Route::get('settings/header-footer', [AdminSettingController::class, 'editHeaderFooter'])->name('settings.header-footer');
    Route::put('settings/header-footer', [AdminSettingController::class, 'updateHeaderFooter'])->name('settings.header-footer.update');

    // CMS Pengaturan Rencana Strategis (Renstra)
    Route::get('settings/renstra', [AdminSettingController::class, 'editRenstra'])->name('settings.renstra');
    Route::put('settings/renstra', [AdminSettingController::class, 'updateRenstra'])->name('settings.renstra.update');

    // CMS Pengaturan Roadmap Penelitian
    Route::get('settings/roadmap', [AdminSettingController::class, 'editRoadmap'])->name('settings.roadmap');
    Route::put('settings/roadmap', [AdminSettingController::class, 'updateRoadmap'])->name('settings.roadmap.update');

    // CMS Struktur Organisasi & Sumber Daya Manusia (SDM)
    Route::get('organization', [AdminOrganizationController::class, 'index'])->name('organization.index');
    Route::put('organization/settings', [AdminOrganizationController::class, 'updateSettings'])->name('organization.settings.update');
    Route::post('organization/members', [AdminOrganizationController::class, 'storeMember'])->name('organization.members.store');
    Route::post('organization/members/reorder', [AdminOrganizationController::class, 'reorderMembers'])->name('organization.members.reorder');
    Route::put('organization/members/{member}', [AdminOrganizationController::class, 'updateMember'])->name('organization.members.update');
    Route::delete('organization/members/{member}', [AdminOrganizationController::class, 'destroyMember'])->name('organization.members.destroy');
    Route::patch('organization/members/{member}/toggle-status', [AdminOrganizationController::class, 'toggleStatus'])->name('organization.members.toggle-status');
});

/*
|--------------------------------------------------------------------------
| Portal Dosen / Peneliti (Pengajuan Usulan & RAB)
|--------------------------------------------------------------------------
*/
Route::prefix('dosen')->middleware(['auth', 'role:dosen'])->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kegiatan', [DosenActivityController::class, 'index'])->name('activities.index');
    Route::get('/publikasi', [DosenPublicationController::class, 'index'])->name('publications.index');
    Route::get('/profil', [DosenProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [DosenProfileController::class, 'update'])->name('profile.update');
    Route::get('/panduan', [DosenGuidelineController::class, 'index'])->name('guidelines.index');
    Route::get('/panduan/{document}/unduh', [DosenGuidelineController::class, 'download'])->name('guidelines.download');

    // Manajemen Pengajuan Usulan & RAB
    Route::resource('proposals', DosenProposalController::class)->except(['index']);
    Route::post('proposals/{proposal}/submit', [DosenProposalController::class, 'submit'])->name('proposals.submit');
    Route::post('proposals/{proposal}/revision', [DosenProposalController::class, 'uploadRevision'])->name('proposals.upload-revision');

    // Review Proposal -> Sub Menu 1: Progres Proposal (PDF Hal. 7-8 & PRD Hal. 12-13)
    Route::get('review-proposal/progres', [DosenProposalProgressController::class, 'index'])->name('proposals.progress');
    Route::get('review-proposal/progres/{proposal}', [DosenProposalProgressController::class, 'show'])->name('proposals.progress.show');
    Route::post('review-proposal/progres/{proposal}/upload-revisi', [DosenProposalProgressController::class, 'uploadRevision'])->name('proposals.progress.upload-revision');

    // Review Proposal -> Sub Menu 2: Revisi Proposal (PDF Hal. 7-8 & PRD Hal. 12-13)
    Route::get('review-proposal/revisi', [DosenProposalRevisionController::class, 'index'])->name('proposals.revisi.index');
    Route::get('review-proposal/revisi/{proposal}', [DosenProposalRevisionController::class, 'show'])->name('proposals.revisi.show');
    Route::post('review-proposal/revisi/{proposal}', [DosenProposalRevisionController::class, 'store'])->name('proposals.revisi.store');

    // Modul 3: Pemantauan dan Evaluasi (Monev - PDF Hal. 7-8 & 12)
    Route::get('monev', [DosenMonevController::class, 'index'])->name('monev.index');
    Route::get('monev/{proposal}', [DosenMonevController::class, 'create'])->name('monev.create');
    Route::post('monev/{proposal}/identitas', [DosenMonevController::class, 'updateIdentitas'])->name('monev.update-identitas');
    Route::post('monev/{proposal}/laporan', [DosenMonevController::class, 'updateLaporan'])->name('monev.update-laporan');
    Route::post('monev/{proposal}', [DosenMonevController::class, 'store'])->name('monev.store');
    Route::get('monev/{proposal}/detail', [DosenMonevController::class, 'show'])->name('monev.show');

    // Kompatibilitas Rute Usulan Monev
    Route::get('proposals/{proposal}/monev', [DosenMonevController::class, 'create'])->name('proposals.monev.create');
    Route::post('proposals/{proposal}/monev', [DosenMonevController::class, 'store'])->name('proposals.monev.store');
    Route::get('proposals/{proposal}/monev/detail', [DosenMonevController::class, 'show'])->name('proposals.monev.show');

    // Modul 4: Review Monev — Submenu Tunggal: 1. Progres Monev
    Route::get('review-monev/progres', [DosenMonevProgressController::class, 'index'])->name('monev.progress');
    Route::get('review-monev/progres/{proposal}', [DosenMonevProgressController::class, 'show'])->name('monev.progress.show');

    // Modul 5: Laporan Kegiatan — Sub Menu 1: 1. Identitas Laporan & Pelaporan Akhir
    Route::get('laporan-kegiatan', [DosenFinalReportController::class, 'index'])->name('final-reports.index');
    Route::get('laporan-kegiatan/{proposal}', [DosenFinalReportController::class, 'create'])->name('final-reports.create');
    Route::post('laporan-kegiatan/{proposal}/identitas', [DosenFinalReportController::class, 'updateIdentitas'])->name('final-reports.update-identitas');
    Route::post('laporan-kegiatan/{proposal}', [DosenFinalReportController::class, 'store'])->name('final-reports.store');
    Route::get('laporan-kegiatan/{proposal}/detail', [DosenFinalReportController::class, 'show'])->name('final-reports.show');
    Route::post('laporan-kegiatan/{proposal}/revisi', [DosenFinalReportController::class, 'uploadRevision'])->name('final-reports.revision');

    // Kompatibilitas Rute Pelaporan Akhir Kegiatan (Laporan Akhir - PDF Hal. 13–14)
    Route::get('proposals/{proposal}/laporan-akhir', [DosenFinalReportController::class, 'create'])->name('proposals.final-report.create');
    Route::post('proposals/{proposal}/laporan-akhir', [DosenFinalReportController::class, 'store'])->name('proposals.final-report.store');
    Route::get('proposals/{proposal}/laporan-akhir/detail', [DosenFinalReportController::class, 'show'])->name('proposals.final-report.show');
    Route::post('proposals/{proposal}/laporan-akhir/revisi', [DosenFinalReportController::class, 'uploadRevision'])->name('proposals.final-report.revision');
});

/*
|--------------------------------------------------------------------------
| Portal Reviewer (Penilaian & Rekomendasi Usulan)
|--------------------------------------------------------------------------
*/
Route::prefix('reviewer')->middleware(['auth', 'role:reviewer'])->name('reviewer.')->group(function () {
    Route::get('/dashboard', [ReviewerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/penugasan', [ReviewerDashboardController::class, 'assignments'])->name('assignments.index');
    Route::get('/riwayat', [ReviewerDashboardController::class, 'history'])->name('history.index');
    Route::get('/reviews/{review}', [ReviewerProposalReviewController::class, 'show'])->name('reviews.show');
    Route::post('/reviews/{review}/agree', [ReviewerProposalReviewController::class, 'agreeReview'])->name('reviews.agree');
    Route::post('/reviews/{review}/reject', [ReviewerProposalReviewController::class, 'rejectReview'])->name('reviews.reject');
    Route::put('/reviews/{review}', [ReviewerProposalReviewController::class, 'update'])->name('reviews.update');

    // Penilaian Kemajuan Monev oleh Reviewer (PDF Hal. 17 & 19)
    Route::get('/reviews/{review}/monev', [ReviewerProposalReviewController::class, 'monevShow'])->name('reviews.monev.show');
    Route::put('/reviews/{review}/monev', [ReviewerProposalReviewController::class, 'monevUpdate'])->name('reviews.monev.update');

    // Penilaian Laporan Akhir oleh Reviewer (PDF Hal. 17 & 19)
    Route::get('/reviews/{review}/laporan-akhir', [ReviewerProposalReviewController::class, 'finalReportShow'])->name('reviews.final-report.show');
    Route::put('/reviews/{review}/laporan-akhir', [ReviewerProposalReviewController::class, 'finalReportUpdate'])->name('reviews.final-report.update');
});

/*
|--------------------------------------------------------------------------
| Pusat Pemberitahuan Dalam Aplikasi (Semua Peran Terotentikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/pemberitahuan', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/pemberitahuan/{notification}/buka', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/pemberitahuan/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});
