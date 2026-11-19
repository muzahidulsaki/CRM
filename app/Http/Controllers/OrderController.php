<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Setting;
use App\Models\User;
use App\Services\LeadService;
use App\Services\OrderService;
use App\Services\PhoneHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of orders with metrics and filters.
     */

    /**
     * Display a listing of orders with metrics and filters.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['customer', 'salesPerson', 'projectManager', 'project']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('company_name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $query->where('service_category', $category);
        }

        if ($orderType = $request->input('type')) {
            if ($orderType !== 'all') {
                $query->where('order_type', $orderType);
            }
        }

        if ($dueType = $request->input('due_type')) {
            if ($dueType === 'initial') {
                $query->where('due_amount', '>', 0);
            } elseif ($dueType === 'monthly') {
                $query->where(function ($q) {
                    $q->where('meta->monthly_due', '>', 0)
                      ->orWhere(function ($sub) {
                          $sub->where('meta->subscription_system', 'Monthly')
                              ->where('meta->subscription_fee', '>', 0);
                      });
                });
            } elseif ($dueType === 'yearly') {
                $query->where(function ($q) {
                    $q->where('meta->yearly_due', '>', 0)
                      ->orWhere(function ($sub) {
                          $sub->where('meta->subscription_system', 'Yearly')
                              ->where('meta->subscription_fee', '>', 0);
                      });
                });
            }
        }

        // Per Page & Pagination Handler (Matching Leads Module)
        $perPageInput = $request->input('per_page', 15);
        if (strtolower((string)$perPageInput) === 'all') {
            $totalCount = (clone $query)->count();
            $perPageCount = max(1, $totalCount);
        } elseif (is_numeric($perPageInput) && intval($perPageInput) > 0) {
            $perPageCount = min(1000, intval($perPageInput));
        } else {
            $perPageCount = 15;
        }

        $orders = $query->orderBy('id', 'desc')->paginate($perPageCount)->withQueryString();

        $activeOrders = Order::where('status', '!=', 'Cancelled')->get();
        $initialDue = floatval($activeOrders->sum('due_amount'));
        $monthlyDue = floatval($activeOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if (isset($m['monthly_due']) && is_numeric($m['monthly_due']) && floatval($m['monthly_due']) > 0) {
                return floatval($m['monthly_due']);
            }
            if (($m['subscription_system'] ?? '') === 'Monthly' && !empty($m['subscription_fee'])) {
                return floatval($m['subscription_fee']);
            }
            return 0;
        }));
        $yearlyDue = floatval($activeOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if (isset($m['yearly_due']) && is_numeric($m['yearly_due']) && floatval($m['yearly_due']) > 0) {
                return floatval($m['yearly_due']);
            }
            if (($m['subscription_system'] ?? '') === 'Yearly' && !empty($m['subscription_fee'])) {
                return floatval($m['subscription_fee']);
            }
            return 0;
        }));

        $metrics = [
            'total' => Order::count(),
            'active' => Order::whereIn('status', ['Confirmed', 'Project Started', 'Working', 'Under Review'])->count(),
            'completed' => Order::whereIn('status', ['Completed', 'Delivered'])->count(),
            'total_sales' => Order::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_due' => $initialDue,
            'initial_due' => $initialDue,
            'monthly_due' => $monthlyDue,
            'yearly_due' => $yearlyDue,
            'creative_count' => Order::where('order_type', 'creative')->count(),
            'ads_count' => Order::where('order_type', 'ads')->count(),
            'soft_count' => Order::where('order_type', 'web_software')->count(),
        ];

        $serviceCategories = Setting::get('service_categories', []);

        return view('orders.index', compact('orders', 'metrics', 'serviceCategories'));
    }

    /**
     * Show form for creating a new order.
     */
    public function create(Request $request): View
    {
        $preselectedQuotation = $request->filled('quotation_id') ? Quotation::with(['lead', 'customer', 'items'])->find($request->input('quotation_id')) : null;
        $preselectedCustomer = null;

        if ($oldClient = $this->resolveOldClientOption()) {
            $preselectedCustomer = $oldClient;
        } elseif ($request->filled('customer_id')) {
            $cust = Customer::find($request->input('customer_id'));
            $preselectedCustomer = $cust ? $this->formatCustomerOption($cust) : null;
        } elseif ($preselectedQuotation?->customer) {
            $preselectedCustomer = $this->formatCustomerOption($preselectedQuotation->customer);
        } elseif ($request->filled('lead_id')) {
            $lead = Lead::find($request->input('lead_id'));
            if ($lead) {
                if ($lead->customer_id) {
                    $cust = Customer::find($lead->customer_id);
                    $preselectedCustomer = $cust ? $this->formatCustomerOption($cust) : null;
                } else {
                    $preselectedCustomer = $this->formatLeadOption($lead);
                }
            }
        }

        $customers = $this->getRecentClientOptions();

        $users = User::where('status', 'active')->orderBy('name')->get();
        $serviceCategories = Setting::get('service_categories', [
            'Web Development',
            'Software / ERP',
            'Video Editing',
            'Graphics Design',
            'Social Media Marketing (SMM)',
            'Digital Marketing / Ads',
            'Mobile App Development',
            'Other'
        ]);

        $orderType = $request->input('type', 'creative');

        return view('orders.create', compact('preselectedQuotation', 'preselectedCustomer', 'customers', 'users', 'serviceCategories', 'orderType'));
    }

    /**
     * Live AJAX search across all active Customers and unconverted Leads.
     */
    public function searchClients(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $customerQuery = Customer::where('status', 'active')
            ->select('id', 'customer_code', 'name', 'company_name', 'phone', 'whatsapp', 'email');

        $leadQuery = Lead::whereNull('customer_id')
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email');

        if ($q !== '') {
            $this->applyClientSearch($customerQuery, $q, ['customer_code']);
            $this->applyClientSearch($leadQuery, $q, ['lead_code', 'token_id']);
        }

        $customers = $customerQuery->latest('id')->limit(20)->get()->map(fn ($c) => $this->formatCustomerOption($c));
        $leads = $leadQuery->latest('id')->limit(30)->get()->map(fn ($l) => $this->formatLeadOption($l));

        return response()->json([
            'results' => $customers->concat($leads)->values(),
        ]);
    }

    private function applyClientSearch($query, string $q, array $codeColumns): void
    {
        $digits = preg_replace('/\D/', '', $q);
        $normalized = $digits !== '' ? PhoneHelper::normalize($q) : null;

        $query->where(function ($sub) use ($q, $digits, $normalized, $codeColumns) {
            $sub->where('name', 'like', "%{$q}%")
                ->orWhere('company_name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('whatsapp', 'like', "%{$q}%");

            foreach ($codeColumns as $col) {
                $sub->orWhere($col, 'like', "%{$q}%");
            }

            if ($digits !== '') {
                $sub->orWhere('normalized_phone', 'like', "%{$digits}%")
                    ->orWhere('normalized_whatsapp', 'like', "%{$digits}%");
            }
            if ($normalized && $normalized !== $digits) {
                $sub->orWhere('normalized_phone', 'like', "%{$normalized}%")
                    ->orWhere('normalized_whatsapp', 'like', "%{$normalized}%");
            }
        });
    }

    private function formatCustomerOption(Customer $c): array
    {
        return [
            'id' => $c->id,
            'type' => 'customer',
            'customer_code' => $c->customer_code,
            'name' => (!empty($c->name) && $c->name !== '-') ? $c->name : ($c->company_name ?: $c->customer_code),
            'company_name' => $c->company_name,
            'phone' => $c->phone,
            'whatsapp' => $c->whatsapp,
            'email' => $c->email,
            'badge' => 'Client',
        ];
    }

    private function formatLeadOption(Lead $l): array
    {
        return [
            'id' => 'lead_' . $l->id,
            'type' => 'lead',
            'customer_code' => $l->lead_code,
            'token_id' => $l->token_id,
            'name' => (!empty($l->name) && $l->name !== '-') ? $l->name : ($l->company_name ?: $l->lead_code),
            'company_name' => $l->company_name,
            'phone' => $l->phone,
            'whatsapp' => $l->whatsapp,
            'email' => $l->email,
            'badge' => 'Lead (' . $l->lead_code . ($l->token_id ? ' / ' . $l->token_id : '') . ')',
        ];
    }

    private function getRecentClientOptions()
    {
        $customersList = Customer::where('status', 'active')
            ->select('id', 'customer_code', 'name', 'company_name', 'phone', 'whatsapp', 'email')
            ->latest('id')
            ->limit(15)
            ->get()
            ->map(fn ($c) => $this->formatCustomerOption($c));

        $leadsList = Lead::whereNull('customer_id')
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email')
            ->latest('id')
            ->limit(15)
            ->get()
            ->map(fn ($l) => $this->formatLeadOption($l));

        return $customersList->concat($leadsList)->values();
    }

    private function resolveOldClientOption(): ?array
    {
        $oldCustomerId = old('customer_id');
        if (!$oldCustomerId) {
            return null;
        }

        if (is_string($oldCustomerId) && str_starts_with($oldCustomerId, 'lead_')) {
            $leadId = intval(str_replace('lead_', '', $oldCustomerId));
            $lead = Lead::find($leadId);
            return $lead ? $this->formatLeadOption($lead) : null;
        }

        if (is_numeric($oldCustomerId)) {
            $cust = Customer::find(intval($oldCustomerId));
            return $cust ? $this->formatCustomerOption($cust) : null;
        }

        return null;
    }

    private function resolveClientSelection(Request $request): void
    {
        $customerId = $request->input('customer_id');
        if (is_string($customerId) && str_starts_with($customerId, 'lead_')) {
            $leadId = intval(str_replace('lead_', '', $customerId));
            $lead = Lead::findOrFail($leadId);
            $customer = LeadService::convertToCustomer($lead, auth()->id());
            $request->merge(['customer_id' => $customer->id]);
        } elseif (!$request->filled('customer_id') && $request->filled('lead_id')) {
            $lead = Lead::findOrFail($request->input('lead_id'));
            $customer = LeadService::convertToCustomer($lead, auth()->id());
            $request->merge(['customer_id' => $customer->id]);
        }
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request): RedirectResponse
    {

    dd($request->all());
    
        // Auto-convert lead to customer if a lead was selected in the Client selection dropdown
        $this->resolveClientSelection($request);

        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'service_category' => ['required', 'string'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'sales_person_id' => ['nullable', 'exists:users,id'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $orderCode = OrderService::generateOrderCode();
        $total = floatval($request->input('total_amount'));
        $paid = floatval($request->input('paid_amount', 0));

        $orderType = $request->input('order_type', 'creative');
        $meta = $request->input('meta', []);

        // Compute paid amount from dynamic payment entries or installments if provided
        $paymentsInput = [];
        if ($orderType === 'creative') {
            $paymentsInput = $request->input('creative_payments', $request->input('payments', []));
        } elseif ($orderType === 'web_software') {
            $paymentsInput = $request->input('soft_payments', $request->input('payments', []));
        }

        $validPayments = [];
        $totalPaid = 0;
        if ($orderType === 'ads' && $total > 0) {
            $validPayments[] = [
                'amount' => $total,
                'payment_date' => $request->input('order_date', now()->toDateString()),
                'payment_method' => $this->normalizePaymentMethod($request->input('ads_payment_method', 'Cash')),
                'notes' => "Full Ads Campaign payment for Order {$orderCode}",
            ];
            $totalPaid = $total;
        } elseif (is_array($paymentsInput) && !empty($paymentsInput)) {
            foreach ($paymentsInput as $p) {
                $pAmt = floatval($p['amount'] ?? 0);
                if ($pAmt > 0) {
                    $validPayments[] = [
                        'amount' => $pAmt,
                        'payment_date' => $p['payment_date'] ?? now()->toDateString(),
                        'payment_method' => $this->normalizePaymentMethod($p['payment_method'] ?? 'Cash'),
                        'notes' => $p['notes'] ?? null,
                    ];
                    $totalPaid += $pAmt;
                }
            }
        }

        if ($totalPaid > 0) {
            $paid = $totalPaid;
        } elseif ($orderType === 'creative') {
            $sumInstallments = floatval($meta['pay_1st'] ?? 0) + floatval($meta['pay_2nd'] ?? 0) + floatval($meta['pay_3rd'] ?? 0);
            if ($sumInstallments > 0) {
                $paid = $sumInstallments;
            }
        } elseif ($orderType === 'web_software') {
            $sumInstallments = 0;
            for ($i = 1; $i <= 7; $i++) {
                $suffix = match($i) { 1 => '1st', 2 => '2nd', 3 => '3rd', default => "{$i}th" };
                $sumInstallments += floatval($meta["pay_{$suffix}"] ?? 0);
            }
            if ($sumInstallments > 0) {
                $paid = $sumInstallments;
            }
        }

        $due = max(0, $total - $paid);

        $order = Order::create([
            'order_code' => $orderCode,
            'customer_id' => $request->input('customer_id'),
            'quotation_id' => $request->input('quotation_id'),
            'sales_person_id' => $request->input('sales_person_id', auth()->id()),
            'project_manager_id' => $request->input('project_manager_id'),
            'service_category' => $request->input('service_category'),
            'order_type' => $orderType,
            'order_source' => $request->input('order_source', 'Direct'),
            'activity_status' => $request->input('activity_status', 'Active'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'total_amount' => $total,
            'paid_amount' => !empty($validPayments) ? 0 : $paid,
            'due_amount' => !empty($validPayments) ? $total : $due,
            'payment_terms' => $request->input('payment_terms'),
            'order_date' => $request->input('order_date'),
            'start_date' => $meta['starting_date'] ?? $request->input('start_date', $request->input('order_date')),
            'expected_delivery_date' => $meta['end_date'] ?? $request->input('expected_delivery_date'),
            'status' => $request->input('status', 'Pending'),
            'notes' => $request->input('notes'),
            'meta' => $meta,
        ]);

        // Record initial payment entries if provided
        if (!empty($validPayments)) {
            $financeService = app(\App\Services\FinanceService::class);
            foreach ($validPayments as $idx => $vPay) {
                $financeService->recordClientPayment([
                    'customer_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'amount' => $vPay['amount'],
                    'payment_date' => $vPay['payment_date'],
                    'payment_method' => $vPay['payment_method'],
                    'notes' => $vPay['notes'] ?? ("Initial Payment #" . ($idx + 1) . " for Order {$order->order_code}"),
                ]);
            }
        }

        // If from quotation, update quotation status
        if ($quotationId = $request->input('quotation_id')) {
            $quotation = Quotation::find($quotationId);
            if ($quotation) {
                $quotation->update([
                    'status' => 'Accepted',
                    'converted_to_order_at' => now(),
                ]);
            }
        }

        ActivityLog::log(
            action: 'order_created',
            description: "New order created: {$order->order_code} ({$order->title}), Total: BDT " . number_format($order->total_amount, 2),
            subject: $order,
            userId: auth()->id()
        );

        // Auto create Project if requested
        if ($request->boolean('create_project')) {
            OrderService::createProjectFromOrder($order, $request->input('project_manager_id'));
        }

        return redirect()->route('orders.index')
            ->with('success', "Order {$order->order_code} created successfully.");
    }

    /**
     * Display order details & linked project.
     */
    public function show(Order $order): View
    {
        $order->load(['customer', 'quotation', 'lead', 'salesPerson', 'projectManager', 'project.tasks', 'clientPayments.receivedBy']);

        return view('orders.show', compact('order'));
    }

    /**
     * Add payment installment to an order.
     */
    public function addPayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'in:Cash,Bank,Bank Transfer,bKash,Nagad,Rocket,Card,Other'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $financeService = app(\App\Services\FinanceService::class);
        $payment = $financeService->recordClientPayment([
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'amount' => floatval($validated['amount']),
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? ('Installment payment for Order ' . $order->order_code),
        ]);

        return back()->with('success', "Payment of BDT " . number_format($payment->amount, 2) . " ({$payment->payment_method}) recorded successfully. Due amount updated.");
    }

    /**
     * Show form for editing order.
     */
    public function edit(Order $order): View
    {
        $order->load(['customer', 'clientPayments']);

        $selectedCustomer = $this->resolveOldClientOption()
            ?? ($order->customer ? $this->formatCustomerOption($order->customer) : null);
        $customers = $this->getRecentClientOptions();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $serviceCategories = Setting::get('service_categories', []);

        $hasReceipts = $order->clientPayments->isNotEmpty();
        $receiptPaidTotal = $hasReceipts ? floatval($order->clientPayments->sum('amount')) : floatval($order->paid_amount);

        return view('orders.edit', compact(
            'order',
            'selectedCustomer',
            'customers',
            'users',
            'serviceCategories',
            'hasReceipts',
            'receiptPaidTotal'
        ));
    }

    private function normalizePaymentMethod(?string $method): string
    {
        $method = trim((string) $method);
        if ($method === 'Bank') {
            return 'Bank Transfer';
        }
        $allowed = ['Cash', 'Bank Transfer', 'bKash', 'Nagad', 'Rocket', 'Card', 'Cheque', 'Other'];
        return in_array($method, $allowed, true) ? $method : 'Cash';
    }

    /**
     * Update order details.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->resolveClientSelection($request);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_type' => ['required', 'in:creative,ads,web_software'],
            'title' => ['required', 'string', 'max:255'],
            'service_category' => ['required', 'string', 'max:100'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date'],
            'sales_person_id' => ['nullable', 'exists:users,id'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'meta' => ['nullable', 'array'],
        ]);

        $orderType = $validated['order_type'];
        $total = floatval($validated['total_amount']);

        // Never overwrite actual payment receipts total with a manually typed number
        $receiptTotal = floatval($order->clientPayments()->sum('amount'));
        $hasReceipts = $order->clientPayments()->exists();
        if ($orderType === 'ads') {
            $paid = $receiptTotal;
        } else {
            $paid = $hasReceipts
                ? $receiptTotal
                : floatval($validated['paid_amount'] ?? $order->paid_amount);
        }
        $due = max(0, $total - $paid);

        $incomingMeta = $request->input('meta', []);
        $meta = array_merge($order->meta ?? [], is_array($incomingMeta) ? $incomingMeta : []);

        if ($orderType === 'ads') {
            $totalDollar = $total > 0 ? round($total / 150, 2) : 0;
            $previousDollar = floatval($meta['previous_dollar'] ?? 0);
            $runningDollar = floatval($meta['running_dollar'] ?? 0);
            $totalDollarCost = round($runningDollar - $previousDollar, 2);
            $dollarDue = round($totalDollar - $totalDollarCost, 2);

            $meta['total_dollar'] = number_format($totalDollar, 2, '.', '');
            $meta['total_dollar_cost'] = number_format($totalDollarCost, 2, '.', '');
            $meta['dollar_due'] = number_format($dollarDue, 2, '.', '');
        }

        $startDate = !empty($meta['starting_date']) ? $meta['starting_date'] : $order->start_date;
        $expectedDelivery = $request->filled('expected_delivery_date')
            ? $validated['expected_delivery_date']
            : (!empty($meta['end_date']) ? $meta['end_date'] : $order->expected_delivery_date);

        $order->update([
            'customer_id' => $validated['customer_id'],
            'order_type' => $orderType,
            'title' => $validated['title'],
            'service_category' => $validated['service_category'],
            'total_amount' => $total,
            'paid_amount' => $paid,
            'due_amount' => $due,
            'order_date' => $validated['order_date'],
            'start_date' => $startDate,
            'expected_delivery_date' => $expectedDelivery,
            'sales_person_id' => $validated['sales_person_id'] ?? null,
            'project_manager_id' => $validated['project_manager_id'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'meta' => $meta,
        ]);

        if ($orderType === 'ads' && $total > $receiptTotal) {
            $diff = round($total - $receiptTotal, 2);
            if ($diff > 0) {
                $financeService = app(\App\Services\FinanceService::class);
                $financeService->recordClientPayment([
                    'customer_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'amount' => $diff,
                    'payment_date' => $validated['order_date'],
                    'payment_method' => $this->normalizePaymentMethod($request->input('ads_payment_method', 'Cash')),
                    'notes' => "Auto Ads Campaign settlement for Order {$order->order_code}",
                ]);
            }
        }

        ActivityLog::log(
            action: 'order_updated',
            description: "Order {$order->order_code} updated.",
            subject: $order,
            userId: auth()->id()
        );

        // return redirect()->route('orders.show', $order)
        //     ->with('success', "Order {$order->order_code} updated successfully.");

        ActivityLog::log(
            action: 'order_updated',
            description: "Order {$order->order_code} updated.",
            subject: $order,
            userId: auth()->id()
        );

        // এখানে অর্ডার টাইপ ধরে আগের ট্যাবে রিডাইরেক্ট করা হচ্ছে
        return redirect()->route('orders.index', ['type' => $order->order_type])
            ->with('success', "Order {$order->order_code} updated successfully.");
    }

    /**
     * Initialize Project from Order if not already created.
     */
    public function initializeProject(Request $request, Order $order): RedirectResponse
    {
        if ($order->project) {
            return redirect()->route('projects.show', $order->project);
        }

        $project = OrderService::createProjectFromOrder($order, $request->input('project_manager_id'));

        return redirect()->route('projects.show', $project)
            ->with('success', "Project {$project->project_code} initialized successfully!");
    }

    /**
     * Quick status update.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'max:50'],
        ]);

        $old = $order->status;
        $order->status = $request->input('status');
        $order->save();

        ActivityLog::log(
            action: 'order_status_updated',
            description: "Order {$order->order_code} status: '{$old}' -> '{$order->status}'",
            subject: $order,
            userId: auth()->id()
        );

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Remove order.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $code = $order->order_code;
        $order->delete();

        ActivityLog::log(
            action: 'order_deleted',
            description: "Order {$code} deleted.",
            subject: null,
            userId: auth()->id()
        );

        return redirect()->route('orders.index')
            ->with('success', "Order {$code} deleted successfully.");
    }
}
