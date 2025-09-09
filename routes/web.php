<?php

use App\Http\Controllers\MachineUser\IndexController as MachineUserIndexController;
use App\Http\Controllers\MachineUser\ShowController as MachineUserShowController;
use App\Http\Controllers\MachineUser\CreateController as MachineUserCreateController;
use App\Http\Controllers\MachineUser\StoreController as MachineUserStoreController;
use App\Http\Controllers\MachineUser\EditController as MachineUserEditController;
use App\Http\Controllers\MachineUser\UpdateController as MachineUserUpdateController;
use App\Http\Controllers\MachineUser\DeleteController as MachineUserDeleteController;

use App\Http\Controllers\Reports\Daily\IndexController as DailyIndexController;
use App\Http\Controllers\Reports\Daily\ShowController as DailyShowController;
use App\Http\Controllers\Reports\Daily\StoreController as DailyStoreController;
use App\Http\Controllers\Reports\Daily\CreateController as DailyCreateController;
use App\Http\Controllers\Reports\Daily\EditController as DailyEditController;
use App\Http\Controllers\Reports\Daily\ExportController as DailyExportController;
use App\Http\Controllers\Reports\Daily\UpdateController as DailyUpdateController;
use App\Http\Controllers\Reports\Daily\DeleteController as DailyDeleteController;

use App\Http\Controllers\Reports\Yearly\IndexController as YearlyIndexController;
use App\Http\Controllers\Reports\Yearly\ShowController as YearlyShowController;
use App\Http\Controllers\Reports\Yearly\StoreController as YearlyStoreController;
use App\Http\Controllers\Reports\Yearly\CreateController as YearlyCreateController;
use App\Http\Controllers\Reports\Yearly\EditController as YearlyEditController;
use App\Http\Controllers\Reports\Yearly\ExportController as YearlyExportController;
use App\Http\Controllers\Reports\Yearly\UpdateController as YearlyUpdateController;
use App\Http\Controllers\Reports\Yearly\DeleteController as YearlyDeleteController;

use App\Http\Controllers\Reports\Deviation\IndexController as DeviationIndexController;
use App\Http\Controllers\Reports\Deviation\ShowController as DeviationShowController;
use App\Http\Controllers\Reports\Deviation\StoreController as DeviationStoreController;
use App\Http\Controllers\Reports\Deviation\CreateController as DeviationCreateController;
use App\Http\Controllers\Reports\Deviation\EditController as DeviationEditController;
use App\Http\Controllers\Reports\Deviation\ExportController as DeviationExportController;
use App\Http\Controllers\Reports\Deviation\UpdateController as DeviationUpdateController;
use App\Http\Controllers\Reports\Deviation\DeleteController as DeviationDeleteController;

use App\Http\Controllers\Task\DeleteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task\IndexController;
use App\Http\Controllers\Task\ShowController;
use App\Http\Controllers\Task\StoreController;
use App\Http\Controllers\Task\UpdateController;
use App\Http\Controllers\Task\CreateController;
use App\Http\Controllers\Task\EditController;

Route::view('/', 'home.index')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/account', 'account.index')->name('account');


//Route Заявки на оборудование

Route::get('/machineUser', [MachineUserIndexController::class, 'index'])->name('index.machineUser');
Route::get('/machineUser/create', [MachineUserCreateController::class, 'create'])->name('create.machineUser');
Route::post('/machineUser', [MachineUserStoreController::class, 'store'])->name('store.machineUser');
Route::get('/machineUser/{machineUser}', [MachineUserShowController::class, 'show'])->name('show.machineUser');
Route::get('/machineUser/{machineUser}/edit', [MachineUserEditController::class, 'edit'])->name('edit.machineUser');
Route::patch('/machineUser/{machineUser}', [MachineUserUpdateController::class, 'update'])->name('update.machineUser');
Route::delete('/machineUser/{machineUser}', [MachineUserDeleteController::class, 'delete'])->name('delete.machineUser');


//Route для работы с отчетами
Route::view('/reports', 'reports.home.index')->name('reports');


//Route отчеты по откланению
Route::get('/reports/deviation', [DeviationIndexController::class, 'index'])->name('index.deviation.report');
Route::get('/reports/deviation/create', [DeviationCreateController::class, 'create'])->name('create.deviation.report');
Route::get('/reports/deviation/export', [DeviationExportController::class, 'export'])->name('export.deviation.report');
Route::post('/reports/deviation', [DeviationStoreController::class, 'store'])->name('store.deviation.report');
Route::get('/reports/deviation/{deviationReport}', [DeviationShowController::class, 'show'])->name('show.deviation.report');
Route::get('/reports/deviation/{deviationReport}/edit', [DeviationEditController::class, 'edit'])->name('edit.deviation.report');
Route::patch('/reports/deviation/{deviationReport}', [DeviationUpdateController::class, 'update'])->name('update.deviation.report');
Route::delete('/reports/deviation/{deviationReport}', [DeviationDeleteController::class, 'delete'])->name('delete.deviation.report');

// Route ежедневный отчет
Route::get('/reports/daily', [DailyIndexController::class, 'index'])->name('index.daily.report');
Route::get('/reports/daily/create', [DailyCreateController::class, 'create'])->name('create.daily.report');
Route::get('/reports/daily/export', [DailyExportController::class, 'export'])->name('export.daily.report');
Route::post('/reports/daily', [DailyStoreController::class, 'store'])->name('store.daily.report');
Route::get('/reports/daily/{dailyReport}', [DailyShowController::class, 'show'])->name('show.daily.report');
Route::get('/reports/daily/{dailyReport}/edit', [DailyEditController::class, 'edit'])->name('edit.daily.report');
Route::patch('/reports/daily/{dailyReport}', [DailyUpdateController::class, 'update'])->name('update.daily.report');
Route::delete('/reports/daily/{dailyReport}', [DailyDeleteController::class, 'delete'])->name('delete.daily.report');

//Route отчеты ТО-2

Route::get('/reports/yearly', [YearlyIndexController::class, 'index'])->name('index.yearly.report');
Route::get('/reports/yearly/create', [YearlyCreateController::class, 'create'])->name('create.yearly.report');
Route::get('/reports/yearly/export', [YearlyExportController::class, 'export'])->name('export.yearly.report');
Route::post('/reports/yearly', [YearlyStoreController::class, 'store'])->name('store.yearly.report');
Route::get('/reports/yearly/{yearlyReport}', [YearlyShowController::class, 'show'])->name('show.yearly.report');
Route::get('/reports/yearly/{yearlyReport}/edit', [YearlyEditController::class, 'edit'])->name('edit.yearly.report');
Route::patch('/reports/yearly/{yearlyReport}', [YearlyUpdateController::class, 'update'])->name('update.yearly.report');
Route::delete('/reports/yearly/{yearlyReport}', [YearlyDeleteController::class, 'delete'])->name('delete.yearly.report');


Route::view('/reports/yearlyTo2', 'reports.yearly.index')->name('reports.yearlyTo2');

//Route для работы с Задачами
Route::get('/task', [IndexController::class, 'index'])->name('index.task');
Route::get('/task/create', [CreateController::class, 'create'])->name('create.task');
Route::get('/task/{task}', [ShowController::class, 'show'])->name('show.task');
Route::post('/task', [StoreController::class, 'store'])->name('store.task');
Route::get('/task/{task}/edit', [EditController::class, 'edit'])->name('edit.task');
Route::patch('/task/{task}', [UpdateController::class, 'update'])->name('update.task');
Route::delete('/task/{task}', [DeleteController::class, 'delete'])->name('delete.task');

