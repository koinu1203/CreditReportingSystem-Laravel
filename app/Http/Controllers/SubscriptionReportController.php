<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DebtsExport;

class SubscriptionReportController extends Controller
{
    public function getCreditReports(Request $request)
    {
        $validated = $request->validate([
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
        ], [
            'endDate.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.'
        ]);

        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');

        // Crear subquery base (subscriptions + subscription_reports)
        $baseSubquery = DB::table('subscriptions as s')
            ->join('subscription_reports as sr', 's.id', '=', 'sr.subscription_id')
            ->select(
                's.id as subscription_id',
                's.full_name',
                's.document',
                's.email',
                's.phone',
                's.created_at as report_created_at',
                'sr.id as report_id'
            )->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('s.created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            });

        // Obtener credit cards usando el subquery
        $creditCards = DB::query()
            ->fromSub($baseSubquery, 'base')
            ->join('report_credit_cards as rcc', 'base.report_id', '=', 'rcc.subscription_report_id')
            ->select(
                'base.subscription_id as id',
                'base.full_name as full_name',
                'base.document as document',
                'base.email as email',
                'base.phone as phone',
                'rcc.bank as company',
                DB::raw("'Tarjeta de Credito' as debt_type"),
                DB::raw("'' as situation"),
                DB::raw("'' as expiration_days"),
                DB::raw("'Financiera' as entity_type"),
                'rcc.used as total_amount',
                'rcc.line as total_line',
                'rcc.used as used_line',
                'base.report_created_at as report_created_at'
                // Estado?
            )
            ->get();

        // Obtener other debts reutilizando el mismo subquery
        $otherDebts = DB::query()
            ->fromSub($baseSubquery, 'base')
            ->join('report_other_debts as rod', 'base.report_id', '=', 'rod.subscription_report_id')
            ->select(
                'base.subscription_id as id',
                'base.full_name as full_name',
                'base.document as document',
                'base.email as email',
                'base.phone as phone',
                'rod.entity as company',
                DB::raw("'Otra Deuda' as debt_type"),
                DB::raw("'' as situation"),
                'rod.expiration_days as expiration_days',
                DB::raw("'comercial' as entity_type"),
                'rod.amount as total_amount',
                DB::raw("'' as total_line"),
                DB::raw("'' as used_line"),
                'base.report_created_at as report_created_at'
                // Estado? 
            )
            ->get();

        // Obtener loans reutilizando el mismo subquery
        $loans = DB::query()
            ->fromSub($baseSubquery, 'base')
            ->join('report_loans as rl', 'base.report_id', '=', 'rl.subscription_report_id')
            ->select(
                'base.subscription_id as id',
                'base.full_name as full_name',
                'base.document as document',
                'base.email as email',
                'base.phone as phone',
                'rl.bank as company',
                DB::raw("'Prestamo' as debt_type"),
                'rl.status as situation',
                'rl.expiration_days as expiration_days',
                DB::raw("'Financiera' as entity_type"),
                'rl.amount as total_amount',
                DB::raw("'' as total_line"),
                DB::raw("'' as used_line"),
                'base.report_created_at as report_created_at'
                // Estado? 

            )
            ->get();

        // Unir todos los resultados en un solo array
        $allDebts = $creditCards->merge($otherDebts)->merge($loans);
        return Excel::download(new DebtsExport($allDebts), 'reportes_deudas.xlsx');
    }

}
