<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\DesignApproval;
use App\Models\DesignFile;
use App\Models\DesignFileVersion;
use App\Models\DesignTask;
use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\JobTicket;
use App\Models\PrintingPress;
use App\Models\PressMembership;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\SalesInvoice;
use App\Models\CustomerPayment;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceField;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\UnitConversion;
use App\Models\User;
use App\Models\WastageReason;
use App\Models\Warehouse;
use App\Models\WorkflowStage;
use App\Models\WorkflowTemplate;
use App\Services\StockService;
use App\Services\WastageService;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Platform ----------
        $platformAdmin = User::create([
            'name' => 'Platform Super Admin',
            'email' => 'admin@phms.test',
            'password' => 'password',
            'is_super_admin' => true,
        ]);

        foreach ([
            ['Setup', true], ['Trimming', true], ['Cutting error', false], ['Print defect', false],
            ['Color mismatch', false], ['Machine issue', false], ['Material defect', false],
            ['Customer change', false], ['Test print', true], ['Other', false],
        ] as [$reason, $normal]) {
            WastageReason::withoutGlobalScopes()->firstOrCreate(
                ['name' => $reason],
                ['normal_process' => $normal, 'printing_press_id' => null]
            );
        }

        // ---------- Tenant: demo printing press ----------
        $press = PrintingPress::create([
            'name' => 'Addis Printing PLC',
            'slug' => 'addis-printing',
            'code' => 'ADDIS',
            'status' => 'active',
            'contact_name' => 'Dawit Haile',
            'phone' => '+251900000001',
            'email' => 'info@addisprinting.test',
            'address' => 'Bole Road, Addis Ababa',
            'currency' => 'ETB',
        ]);

        app(TenantContext::class)->setPressId($press->id);

        $branch = Branch::create(['name' => 'Main Branch', 'code' => 'MAIN']);
        foreach (['Sales', 'Design', 'Pre-press', 'Production', 'Finishing', 'Store', 'Finance'] as $dept) {
            Department::create(['name' => $dept]);
        }
        $warehouse = Warehouse::create(['name' => 'Main Store', 'code' => 'STR-1', 'branch_id' => $branch->id]);

        $owner = User::create(['name' => 'Press Owner', 'email' => 'owner@addis.test', 'password' => 'password']);
        $designer = User::create(['name' => 'Meron Designer', 'email' => 'designer@addis.test', 'password' => 'password']);
        $production = User::create(['name' => 'Samuel Production', 'email' => 'production@addis.test', 'password' => 'password']);
        $store = User::create(['name' => 'Hanna Storekeeper', 'email' => 'store@addis.test', 'password' => 'password']);

        foreach ([
            [$owner, 'owner'], [$designer, 'designer'], [$production, 'production_manager'], [$store, 'storekeeper'],
        ] as [$user, $role]) {
            PressMembership::create([
                'user_id' => $user->id,
                'printing_press_id' => $press->id,
                'role' => $role,
                'branch_id' => $branch->id,
                'is_default' => true,
            ]);
        }

        // ---------- Units & conversions ----------
        $units = [];
        foreach ([
            ['Piece', 'pcs', 'quantity'], ['Sheet', 'sheet', 'quantity'], ['Ream', 'ream', 'quantity'],
            ['Roll', 'roll', 'length'], ['Meter', 'm', 'length'], ['Square meter', 'm2', 'area'],
            ['Kilogram', 'kg', 'weight'], ['Gram', 'g', 'weight'], ['Liter', 'ltr', 'volume'],
        ] as [$name, $symbol, $dimension]) {
            $units[$symbol] = Unit::create(['name' => $name, 'symbol' => $symbol, 'dimension' => $dimension]);
        }

        UnitConversion::create([
            'from_unit_id' => $units['roll']->id,
            'to_unit_id' => $units['m']->id,
            'factor' => 30,
            'note' => 'One flex roll equals 30 linear meters',
        ]);

        // ---------- Catalogue ----------
        $categories = [];
        foreach (['Large-format printing', 'Commercial printing', 'Stamp and seal work', 'Garments and textile'] as $name) {
            $categories[$name] = ServiceCategory::create(['name' => $name]);
        }

        $bannerWorkflow = WorkflowTemplate::create(['name' => 'Banner full workflow']);
        foreach (['Design', 'Artwork Approval', 'Pre-press', 'Printing', 'Cutting & Finishing', 'Quality Inspection', 'Delivery'] as $i => $stage) {
            WorkflowStage::create([
                'workflow_template_id' => $bannerWorkflow->id,
                'name' => $stage,
                'sequence' => $i + 1,
            ]);
        }

        $stampWorkflow = WorkflowTemplate::create(['name' => 'Stamp workflow']);
        foreach (['Design / Typesetting', 'Manufacture', 'Quality Inspection', 'Collection'] as $i => $stage) {
            WorkflowStage::create([
                'workflow_template_id' => $stampWorkflow->id,
                'name' => $stage,
                'sequence' => $i + 1,
            ]);
        }

        $banner = Service::create([
            'service_category_id' => $categories['Large-format printing']->id,
            'name' => 'Flex Banner / Billboard',
            'code' => 'FLX-BAN',
            'pricing_method' => 'area_qty',
            'rate' => 250, // ETB per m2
            'measurement_unit_id' => $units['m2']->id,
            'approval_policy' => 'both',
            'design_required' => true,
            'workflow_template_id' => $bannerWorkflow->id,
            'description' => 'Width x height x quantity x rate per m2, plus finishing add-ons.',
        ]);
        foreach ([
            ['Width', 'number', 'm', 1], ['Height', 'number', 'm', 2],
            ['Material', 'select', null, 3], ['Finishing', 'select', null, 4],
            ['Instructions', 'text', null, 5],
        ] as [$label, $type, $unitSymbol, $order]) {
            ServiceField::create([
                'service_id' => $banner->id,
                'label' => $label,
                'field_type' => $type,
                'unit_id' => $unitSymbol ? $units[$unitSymbol]->id : null,
                'options' => $label === 'Material' ? ['flex', 'vinyl', 'backlit'] : ($label === 'Finishing' ? ['eyelets', 'rods', 'laminate'] : null),
                'required' => in_array($label, ['Width', 'Height']),
                'display_order' => $order,
            ]);
        }
        $banner->addons()->createMany([
            ['name' => 'Eyelets per m2', 'price_type' => 'per_sqm', 'amount' => 15],
            ['name' => 'Installation rods', 'price_type' => 'fixed', 'amount' => 200],
        ]);

        $stamp = Service::create([
            'service_category_id' => $categories['Stamp and seal work']->id,
            'name' => 'Rubber Stamp',
            'code' => 'STMP',
            'pricing_method' => 'setup_plus',
            'rate' => 150,
            'setup_fee' => 100,
            'approval_policy' => 'manager',
            'design_required' => true,
            'workflow_template_id' => $stampWorkflow->id,
        ]);

        $cards = Service::create([
            'service_category_id' => $categories['Commercial printing']->id,
            'name' => 'Business Cards',
            'code' => 'BIZ-CARD',
            'pricing_method' => 'package',
            'rate' => 3.5,
            'tiers' => [
                ['min' => 1, 'max' => 99, 'price' => 350],
                ['min' => 100, 'max' => 499, 'price' => 550],
                ['min' => 500, 'max' => null, 'price' => 900],
            ],
            'approval_policy' => 'none',
            'design_required' => false,
        ]);

        $tshirt = Service::create([
            'service_category_id' => $categories['Garments and textile']->id,
            'name' => 'Printed T-Shirt',
            'code' => 'TSHIRT',
            'pricing_method' => 'variant',
            'rate' => 220,
        ]);

        // ---------- Inventory ----------
        $paperCategory = InventoryCategory::create(['name' => 'Paper & Board']);
        $inkCategory = InventoryCategory::create(['name' => 'Ink & Toner']);
        $flexCategory = InventoryCategory::create(['name' => 'Large-format Media']);

        $flexRoll = InventoryItem::create([
            'inventory_category_id' => $flexCategory->id,
            'sku' => 'FLX-ROLL',
            'name' => 'Flex banner roll (30m)',
            'material_type' => 'raw',
            'base_unit' => 'roll',
            'dimension' => 'length',
            'reorder_level' => 2,
        ]);
        $laminate = InventoryItem::create([
            'inventory_category_id' => $flexCategory->id,
            'sku' => 'LAM-ROLL',
            'name' => 'Laminate roll',
            'material_type' => 'raw',
            'base_unit' => 'roll',
            'reorder_level' => 1,
        ]);
        $paper = InventoryItem::create([
            'inventory_category_id' => $paperCategory->id,
            'sku' => 'PAP-A3',
            'name' => 'A3 coated sheet',
            'material_type' => 'raw',
            'base_unit' => 'sheet',
            'reorder_level' => 100,
        ]);
        $ink = InventoryItem::create([
            'inventory_category_id' => $inkCategory->id,
            'sku' => 'INK-CYAN',
            'name' => 'Cyan ink 1L',
            'material_type' => 'consumable',
            'base_unit' => 'ltr',
            'reorder_level' => 5,
        ]);

        StockService::postMovement(item: $flexRoll, type: 'receipt', quantity: 4, to: $warehouse, unitCost: 1200);
        StockService::postMovement(item: $laminate, type: 'receipt', quantity: 2, to: $warehouse, unitCost: 900);
        StockService::postMovement(item: $paper, type: 'receipt', quantity: 500, to: $warehouse, unitCost: 12);
        StockService::postMovement(item: $ink, type: 'receipt', quantity: 20, to: $warehouse, unitCost: 350);

        // ---------- Purchasing ----------
        $supplier = Supplier::create([
            'name' => 'Ethio Paper & Media Supply',
            'phone' => '+251911220033',
            'email' => 'sales@ethiopapers.test',
            'payment_terms' => 'Net 15',
        ]);

        $po = PurchaseOrder::create([
            'supplier_id' => $supplier->id,
            'number' => \App\Services\NumberSequenceService::next('purchase', 'PO-'),
            'status' => 'approved',
        ]);
        $poItem = PurchaseOrderItem::create([
            'purchase_order_id' => $po->id,
            'inventory_item_id' => $paper->id,
            'quantity' => 200,
            'unit_cost' => 12.5,
        ]);
        $receipt = GoodsReceipt::create([
            'purchase_order_id' => $po->id,
            'warehouse_id' => $warehouse->id,
        ]);
        GoodsReceiptItem::create([
            'goods_receipt_id' => $receipt->id,
            'purchase_order_item_id' => $poItem->id,
            'inventory_item_id' => $paper->id,
            'received_quantity' => 200,
            'damaged_quantity' => 5,
            'unit_cost' => 12.5,
        ]);
        $receipt->post();

        // ---------- Customers & sales ----------
        $customer = Customer::create([
            'code' => 'CUST-00001',
            'type' => 'organization',
            'name' => 'Selam Advertising',
            'company' => 'Selam Advertising PLC',
            'phone' => '+251911554433',
            'email' => 'orders@selam.test',
            'tax_id' => 'TIN-0044321',
        ]);
        CustomerContact::create(['customer_id' => $customer->id, 'name' => 'Ato Kebede', 'phone' => '+251911000222']);

        $quotation = Quotation::create([
            'branch_id' => $branch->id,
            'customer_id' => $customer->id,
            'number' => \App\Services\NumberSequenceService::next('quotation', 'QTN-'),
            'status' => 'accepted',
            'valid_until' => now()->addDays(10)->toDateString(),
            'created_by' => $owner->id,
        ]);
        QuotationItem::buildFor($quotation, $banner, [
            'quantity' => 3, 'width' => 2, 'height' => 1, 'Material' => 'flex', 'Finishing' => 'eyelets',
        ], ['quantity' => 3, 'tax_percent' => 15, 'addon_ids' => [$banner->addons()->first()->id]]);
        QuotationItem::buildFor($quotation, $stamp, ['quantity' => 4], ['quantity' => 4]);
        $quotation->recalculate();

        $order = $quotation->convertToOrder();

        // ---------- Design approval for the banner job ----------
        $bannerItem = $order->items()->where('service_id', $banner->id)->first();
        $task = DesignTask::create([
            'order_item_id' => $bannerItem->id,
            'title' => 'Selam banner artwork',
            'brief' => '3 x 2m banner, brand colors per brand book.',
            'status' => 'assigned',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);
        $task->designers()->attach($designer->id);
        $file = DesignFile::create(['design_task_id' => $task->id, 'title' => 'banner-master']);
        $file->refresh();
        $version = new DesignFileVersion([
            'path' => 'seed/banner-v1.pdf',
            'original_name' => 'banner-v1.pdf',
            'mime_type' => 'application/pdf',
            'size' => 0,
            'uploaded_by' => $designer->id,
        ]);
        $version->design_file_id = $file->id;
        $file->addVersion($version);
        $file->recordApproval($version, 'approved', $owner, 'Matches brief.');

        // ---------- Production ----------
        $job = $bannerItem->productionJobs()->first();
        StockService::postMovement(
            item: $flexRoll, type: 'consumption', quantity: 1, from: $warehouse, source: $job,
            note: 'Flex used for '.$job->number,
        );
        $job->start();
        $stage = $job->stages()->where('name', 'Printing')->first();
        $stage->transition('in_progress');
        $stage->transition('completed');

        WastageService::record(
            job: $job,
            wastedQuantity: 0.2,
            unit: 'roll',
            category: 'normal',
            item: $flexRoll,
            warehouse: $warehouse,
            reasonCode: 'Trimming',
            expectedWastage: 0.1,
        );

        $job->recordOutput(3);

        // ---------- Finance ----------
        $invoice = SalesInvoice::issueFor($order);
        CustomerPayment::record($customer, round($invoice->total * 0.5, 2), 'bank', $invoice, 'TRF-10024');

        $rentCategory = ExpenseCategory::create(['name' => 'Rent']);
        Expense::create([
            'expense_category_id' => $rentCategory->id,
            'branch_id' => $branch->id,
            'description' => 'Workshop rent - '.now()->format('F'),
            'amount' => 15000,
            'spent_on' => now()->toDateString(),
        ]);

        // ---------- Isolation check (SRS 25) ----------
        $other = PrintingPress::create([
            'name' => 'Adama Digital Print',
            'slug' => 'adama-digital',
            'status' => 'active',
            'currency' => 'ETB',
        ]);
        app(TenantContext::class)->setPressId($other->id);
        $otherBranch = Branch::create(['name' => 'Adama Branch', 'code' => 'AD-1']);
        $otherCustomerCount = Customer::count();

        $this->command?->info('PHMS seed completed.');
        $this->command?->table(['Check', 'Result'], [
            ['Banner quotation snapshot total', (string) $quotation->fresh()->total],
            ['Order number', $order->fresh()->number],
            ['Job number / status', $job->fresh()->number.' / '.$job->fresh()->status],
            ['Invoice number / paid', $invoice->fresh()->number.' / '.$invoice->fresh()->paid_total],
            ['Customers visible inside Adama tenant (expected 0)', (string) $otherCustomerCount],
        ]);

        app(TenantContext::class)->setPressId($press->id);
    }
}
