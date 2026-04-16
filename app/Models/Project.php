<?php

namespace App\Models;

use App\Models\ProjectSale;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'location',
        'start_date',
        'end_date',
        'status',
        'land_price',
        'construction_budget',
        // plan columns
        'planned_units',
        'planned_sales',
        'planned_construction_budget',
        'planned_marketing_budget',
        'planned_revenue',
        'planned_profit',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'planned_construction_budget' => 'decimal:2',
        'planned_marketing_budget' => 'decimal:2',
        'planned_revenue' => 'decimal:2',
        'planned_profit' => 'decimal:2',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function projectSales()
    {
        return $this->hasMany(ProjectSale::class);
    }

    public function finances()
    {
        return $this->hasMany(Finance::class);
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProjectProgress::class);
    }

    public function budgetItems()
    {
        return $this->hasMany(ProjectBudgetItem::class);
    }

    public function financeItems()
    {
        return $this->hasMany(ProjectFinanceItem::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    // Calculated Methods
    public function getTotalUnits()
    {
        return $this->units()->count();
    }

    public function getSoldUnits()
    {
        return $this->units()->where('status', 'sold')->count();
    }

    public function getReadyStockUnits()
    {
        return $this->units()->where('status', 'available')->count();
    }

    public function getProgressUnits()
    {
        return $this->units()->where('status', 'on_progress')->count();
    }

    public function getTotalCashIn()
    {
        return $this->finances()
            ->where('type', 'cash_in')
            ->sum('amount');
    }

    public function getTotalCashOut()
    {
        return $this->finances()
            ->where('type', 'cash_out')
            ->sum('amount');
    }

    public function getCapital()
    {
        return $this->finances()
            ->where('type', 'cash_out')
            ->where('category', 'modal')
            ->sum('amount');
    }

    public function getProfit()
    {
        return $this->getTotalCashIn() - ($this->getTotalCashOut() - $this->getCapital());
    }

    public function getBalance()
    {
        return $this->getTotalCashIn() - $this->getTotalCashOut();
    }

    // New auto-calculated accessors
    public function getTotalPendapatanAttribute()
    {
        return $this->financeItems()->whereHas('category', function ($q) {
            $q->where('tipe', 'cash_in');
        })->sum('actual_amount');
    }

    public function getTotalPengeluaranAttribute()
    {
        return $this->financeItems()->whereHas('category', function ($q) {
            $q->where('tipe', 'cash_out');
        })->sum('actual_amount');
    }

    public function getProfitAttribute()
    {
        return $this->total_pendapatan - $this->total_pengeluaran;
    }

    public function getTotalSaldoAttribute()
    {
        return $this->accounts()->sum('saldo');
    }

    public function getProgressPercentage()
    {
        $totalUnits = $this->getTotalUnits();
        
        if ($totalUnits > 0) {
            // Calculate progress based on unit completion
            $soldUnits = $this->getSoldUnits();
            $progressUnits = $this->getProgressUnits();
            
            // Sold units = 100% complete, progress units = 50% complete (assuming)
            $completedUnits = $soldUnits + ($progressUnits * 0.5);
            return round(($completedUnits / $totalUnits) * 100, 1);
        }
        
        // Fallback to budget progress if no units
        $totalBudget = $this->budgetItems()->sum('plan_total');
        if ($totalBudget > 0) {
            $actualBudget = $this->budgetItems()->sum('actual_total');
            return round(($actualBudget / $totalBudget) * 100, 1);
        }
        
        return 0;
    }
}
