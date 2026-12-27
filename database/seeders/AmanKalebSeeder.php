<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\CustomerPayment;
use App\Models\Department;
use App\Models\DesignFile;
use App\Models\DesignFileVersion;
use App\Models\DesignTask;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\PressMembership;
use App\Models\PrintingPress;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\SalesInvoice;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServiceCategory;
use App\Models\ServiceField;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\WorkflowStage;
use App\Models\WorkflowTemplate;
use App\Models\User;
use App\Services\NumberSequenceService;
use App\Services\StockService;
use App\Services\WastageService;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;

class AmanKalebSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAmanPrinting();
        $this->seedKalebPrinting();

        $this->command->info('');
        $this->command->info('✅  Aman Printing Press & Kaleb Printing Press seeded successfully!');
        $this->command->info('');
        $this->command->table(
            ['Press', 'Email', 'Role', 'Password'],
            [
                // Aman
                ['Aman Printing', 'aman.owner@phms.test',      'Owner',              'password'],
                ['Aman Printing', 'aman.sales@phms.test',       'Sales Officer',      'password'],
                ['Aman Printing', 'aman.designer@phms.test',    'Designer',           'password'],
                ['Aman Printing', 'aman.approver@phms.test',    'Design Approver',    'password'],
                ['Aman Printing', 'aman.production@phms.test',  'Production Manager', 'password'],
                ['Aman Printing', 'aman.operator@phms.test',    'Operator',           'password'],
                ['Aman Printing', 'aman.store@phms.test',       'Storekeeper',        'password'],
                ['Aman Printing', 'aman.cashier@phms.test',     'Cashier',            'password'],
                ['Aman Printing', 'aman.qc@phms.test',          'Quality Controller', 'password'],
                ['Aman Printing', 'aman.delivery@phms.test',    'Delivery Officer',   'password'],
                // Kaleb
                ['Kaleb Printing', 'kaleb.owner@phms.test',     'Owner',              'password'],
                ['Kaleb Printing', 'kaleb.sales@phms.test',      'Sales Officer',      'password'],
                ['Kaleb Printing', 'kaleb.designer@phms.test',   'Designer',           'password'],
                ['Kaleb Printing', 'kaleb.production@phms.test', 'Production Manager', 'password'],
                ['Kaleb Printing', 'kaleb.store@phms.test',      'Storekeeper',        'password'],
                ['Kaleb Printing', 'kaleb.cashier@phms.test',    'Cashier',            'password'],
                ['Kaleb Printing', 'kaleb.accountant@phms.test', 'Accountant',         'password'],
            ]
        );
    }

    // =========================================================================
    //  AMAN PRINTING PRESS
    // =========================================================================
    private function seedAmanPrinting(): void
    {
        $this->command->info('Seeding Aman Printing Press...');

        // ── Press ──────────────────────────────────────────────────────────
        $press = PrintingPress::create([
            'name'         => 'Aman Printing Press',
            'slug'         => 'aman-printing',
            'code'         => 'AMAN',
            'status'       => 'active',
            'contact_name' => 'Aman Tesfaye',
            'phone'        => '+251911100001',
            'email'        => 'info@amanprinting.test',
            'address'      => 'Merkato, Addis Ababa',
            'currency'     => 'ETB',
            'timezone'     => 'Africa/Addis_Ababa',
        ]);

        app(TenantContext::class)->setPressId($press->id);

        // ── Branches & departments ─────────────────────────────────────────
        $mainBranch   = Branch::create(['name' => 'Main Branch – Merkato', 'code' => 'MRK']);
        $bolebrBranch = Branch::create(['name' => 'Bole Branch',           'code' => 'BOL']);

        foreach (['Sales', 'Design', 'Pre-press', 'Production', 'Finishing', 'Store', 'Finance', 'Delivery'] as $d) {
            Department::create(['name' => $d]);
        }

        $mainWarehouse = Warehouse::create(['name' => 'Main Warehouse',   'code' => 'WH-01', 'branch_id' => $mainBranch->id]);
        $boleWarehouse = Warehouse::create(['name' => 'Bole Store',       'code' => 'WH-02', 'branch_id' => $bolebrBranch->id]);

        // ── Users / Staff ──────────────────────────────────────────────────
        $users = $this->createStaff($press, $mainBranch, [
            ['Aman Tesfaye',    'aman.owner@phms.test',      'owner'],
            ['Liya Bekele',     'aman.sales@phms.test',       'sales'],
            ['Yonas Girma',     'aman.designer@phms.test',    'designer'],
            ['Sara Mekonnen',   'aman.approver@phms.test',    'design_approver'],
            ['Bereket Alemu',   'aman.production@phms.test',  'production_manager'],
            ['Fitsum Haile',    'aman.operator@phms.test',    'operator'],
            ['Tigist Worku',    'aman.store@phms.test',       'storekeeper'],
            ['Abel Tadesse',    'aman.cashier@phms.test',     'cashier'],
            ['Hiwot Negash',    'aman.qc@phms.test',          'qc'],
            ['Dawit Kebede',    'aman.delivery@phms.test',    'delivery'],
        ]);

        $owner      = $users['aman.owner@phms.test'];
        $designer   = $users['aman.designer@phms.test'];
        $production = $users['aman.production@phms.test'];

        // ── Units ──────────────────────────────────────────────────────────
        $units = $this->createUnits();

        // ── Service catalogue ─────────────────────────────────────────────
        $largeFmt  = ServiceCategory::create(['name' => 'Large-format Printing']);
        $commercial= ServiceCategory::create(['name' => 'Commercial Printing']);
        $stamps    = ServiceCategory::create(['name' => 'Stamp & Seal']);
        $garments  = ServiceCategory::create(['name' => 'Garments & Textile']);
        $finishing = ServiceCategory::create(['name' => 'Finishing Services']);

        $bannerWf = $this->createWorkflow('Banner Workflow', [
            'Design', 'Artwork Approval', 'Pre-press', 'Printing',
            'Cutting & Finishing', 'Quality Check', 'Delivery',
        ]);
        $stampWf = $this->createWorkflow('Stamp Workflow', [
            'Design / Typesetting', 'Manufacture', 'QC', 'Collection',
        ]);
        $cardWf = $this->createWorkflow('Business Card Workflow', [
            'Design', 'Pre-press', 'Printing', 'Cutting', 'QC', 'Delivery',
        ]);

        $banner = Service::create([
            'service_category_id'  => $largeFmt->id,
            'name'                 => 'Flex Banner / Billboard',
            'code'                 => 'BAN-FLEX',
            'pricing_method'       => 'area_qty',
            'rate'                 => 280,
            'setup_fee'            => 0,
            'minimum_charge'       => 500,
            'rush_fee'             => 300,
            'measurement_unit_id'  => $units['m2']->id,
            'approval_policy'      => 'both',
            'design_required'      => true,
            'workflow_template_id' => $bannerWf->id,
            'description'          => 'High-quality flex banner printing. Width × Height × Qty × rate/m².',
        ]);
        ServiceField::create(['service_id'=>$banner->id,'label'=>'Width (m)',  'field_type'=>'number','unit_id'=>$units['m']->id, 'required'=>true, 'display_order'=>1]);
        ServiceField::create(['service_id'=>$banner->id,'label'=>'Height (m)', 'field_type'=>'number','unit_id'=>$units['m']->id, 'required'=>true, 'display_order'=>2]);
        ServiceField::create(['service_id'=>$banner->id,'label'=>'Material',   'field_type'=>'select','options'=>['flex','vinyl','backlit','mesh'], 'required'=>true, 'display_order'=>3]);
        ServiceField::create(['service_id'=>$banner->id,'label'=>'Finishing',  'field_type'=>'select','options'=>['eyelets','rods','laminate','none'], 'display_order'=>4]);
        ServiceField::create(['service_id'=>$banner->id,'label'=>'Instructions','field_type'=>'text','display_order'=>5]);
        ServiceAddon::create(['name'=>'Eyelets (per m²)',   'price_type'=>'per_sqm','amount'=>18,  'service_id'=>$banner->id]);
        ServiceAddon::create(['name'=>'Aluminium rods',     'price_type'=>'fixed',  'amount'=>250, 'service_id'=>$banner->id]);
        ServiceAddon::create(['name'=>'Matte laminate',     'price_type'=>'per_sqm','amount'=>22,  'service_id'=>$banner->id]);

        $sticker = Service::create([
            'service_category_id'  => $largeFmt->id,
            'name'                 => 'Vinyl Sticker / Wall Graphic',
            'code'                 => 'STK-VNL',
            'pricing_method'       => 'area_qty',
            'rate'                 => 320,
            'minimum_charge'       => 200,
            'measurement_unit_id'  => $units['m2']->id,
            'approval_policy'      => 'manager',
            'design_required'      => true,
            'workflow_template_id' => $bannerWf->id,
        ]);

        $bizCard = Service::create([
            'service_category_id'  => $commercial->id,
            'name'                 => 'Business Cards',
            'code'                 => 'BIZ-CARD',
            'pricing_method'       => 'package',
            'rate'                 => 4,
            'tiers'                => [
                ['min'=>50,  'max'=>99,  'price'=>420,  'per_package'=>false],
                ['min'=>100, 'max'=>249, 'price'=>650,  'per_package'=>false],
                ['min'=>250, 'max'=>499, 'price'=>980,  'per_package'=>false],
                ['min'=>500, 'max'=>null,'price'=>1600, 'per_package'=>false],
            ],
            'approval_policy'      => 'none',
            'design_required'      => false,
            'workflow_template_id' => $cardWf->id,
        ]);
        ServiceField::create(['service_id'=>$bizCard->id,'label'=>'Paper type','field_type'=>'select','options'=>['standard','glossy','matte','kraft'],'display_order'=>1]);
        ServiceField::create(['service_id'=>$bizCard->id,'label'=>'Sides',     'field_type'=>'select','options'=>['single-sided','double-sided'],  'display_order'=>2]);

        $flyer = Service::create([
            'service_category_id'  => $commercial->id,
            'name'                 => 'Flyer / Leaflet',
            'code'                 => 'FLY-A5',
            'pricing_method'       => 'per_item',
            'rate'                 => 3.5,
            'minimum_charge'       => 350,
            'approval_policy'      => 'none',
            'design_required'      => false,
        ]);

        $stamp = Service::create([
            'service_category_id'  => $stamps->id,
            'name'                 => 'Self-inking Rubber Stamp',
            'code'                 => 'STMP-SI',
            'pricing_method'       => 'setup_plus',
            'rate'                 => 180,
            'setup_fee'            => 120,
            'approval_policy'      => 'manager',
            'design_required'      => true,
            'workflow_template_id' => $stampWf->id,
        ]);
        ServiceField::create(['service_id'=>$stamp->id,'label'=>'Stamp size','field_type'=>'select','options'=>['small (38×14mm)','medium (47×18mm)','large (58×22mm)','XL (70×25mm)'],'required'=>true,'display_order'=>1]);
        ServiceField::create(['service_id'=>$stamp->id,'label'=>'Wording',   'field_type'=>'text', 'required'=>true,'display_order'=>2]);
        ServiceField::create(['service_id'=>$stamp->id,'label'=>'Ink color', 'field_type'=>'select','options'=>['blue','red','black','green'],'display_order'=>3]);

        $tshirt = Service::create([
            'service_category_id'  => $garments->id,
            'name'                 => 'Printed T-Shirt (DTF)',
            'code'                 => 'TSH-DTF',
            'pricing_method'       => 'variant',
            'rate'                 => 250,
            'approval_policy'      => 'manager',
            'design_required'      => true,
        ]);

        $lamin = Service::create([
            'service_category_id'  => $finishing->id,
            'name'                 => 'Lamination (per m²)',
            'code'                 => 'LAM-M2',
            'pricing_method'       => 'area',
            'rate'                 => 60,
            'approval_policy'      => 'none',
            'design_required'      => false,
        ]);

        // ── Inventory ─────────────────────────────────────────────────────
        $mediaCat = InventoryCategory::create(['name' => 'Large-format Media']);
        $paperCat = InventoryCategory::create(['name' => 'Paper & Board']);
        $inkCat   = InventoryCategory::create(['name' => 'Ink & Consumables']);

        $flex  = InventoryItem::create(['inventory_category_id'=>$mediaCat->id,'sku'=>'AMAN-FLX','name'=>'Flex roll 30m','material_type'=>'raw','base_unit'=>'roll','reorder_level'=>3]);
        $vinyl = InventoryItem::create(['inventory_category_id'=>$mediaCat->id,'sku'=>'AMAN-VNL','name'=>'Vinyl roll 30m','material_type'=>'raw','base_unit'=>'roll','reorder_level'=>2]);
        $a3pap = InventoryItem::create(['inventory_category_id'=>$paperCat->id,'sku'=>'AMAN-A3G','name'=>'A3 Glossy sheet','material_type'=>'raw','base_unit'=>'sheet','reorder_level'=>200]);
        $inkC  = InventoryItem::create(['inventory_category_id'=>$inkCat->id,  'sku'=>'AMAN-INK-C','name'=>'Cyan ink 1L','material_type'=>'consumable','base_unit'=>'ltr','reorder_level'=>5]);
        $inkM  = InventoryItem::create(['inventory_category_id'=>$inkCat->id,  'sku'=>'AMAN-INK-M','name'=>'Magenta ink 1L','material_type'=>'consumable','base_unit'=>'ltr','reorder_level'=>5]);

        // Open stock
        StockService::postMovement(item:$flex,  type:'receipt', quantity:6,   to:$mainWarehouse, unitCost:1400);
        StockService::postMovement(item:$vinyl, type:'receipt', quantity:4,   to:$mainWarehouse, unitCost:1600);
        StockService::postMovement(item:$a3pap, type:'receipt', quantity:1000,to:$mainWarehouse, unitCost:14);
        StockService::postMovement(item:$inkC,  type:'receipt', quantity:30,  to:$mainWarehouse, unitCost:380);
        StockService::postMovement(item:$inkM,  type:'receipt', quantity:30,  to:$mainWarehouse, unitCost:380);

        // ── Supplier & PO ─────────────────────────────────────────────────
        $supplier = Supplier::create([
            'name'          => 'Ethio Media Supplies PLC',
            'phone'         => '+251911777001',
            'email'         => 'sales@ethiomedia.test',
            'payment_terms' => 'Net 15',
        ]);

        // ── Customers ─────────────────────────────────────────────────────
        $customers = [
            Customer::create(['code'=>'AMAN-C001','type'=>'organization','name'=>'Zemen Bank','company'=>'Zemen Bank S.C.','phone'=>'+251115570011','email'=>'procurement@zemenbank.test','tax_id'=>'TIN-10021']),
            Customer::create(['code'=>'AMAN-C002','type'=>'organization','name'=>'Dashen Brewery','company'=>'Dashen Brewery PLC','phone'=>'+251115570022','email'=>'mkt@dashen.test']),
            Customer::create(['code'=>'AMAN-C003','type'=>'individual', 'name'=>'Mekdes Alemu','phone'=>'+251922334455','email'=>'mekdes@gmail.test']),
            Customer::create(['code'=>'AMAN-C004','type'=>'organization','name'=>'Bethel School','company'=>'Bethel Primary School','phone'=>'+251911223344']),
            Customer::create(['code'=>'AMAN-C005','type'=>'individual', 'name'=>'Robel Tsegaye','phone'=>'+251933445566']),
        ];

        CustomerContact::create(['customer_id'=>$customers[0]->id,'name'=>'Ato Girma','phone'=>'+251911000111','role'=>'Procurement Manager']);
        CustomerContact::create(['customer_id'=>$customers[1]->id,'name'=>'W/ro Feven','phone'=>'+251911000222','role'=>'Marketing Director']);

        // ── Quotations → Orders ───────────────────────────────────────────

        // Order 1: Zemen Bank – banners
        $q1 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[0]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','valid_until'=>now()->addDays(7)->toDateString(),'created_by'=>$owner->id]);
        QuotationItem::buildFor($q1, $banner, ['width'=>3,'height'=>1.5,'quantity'=>5,'Material'=>'flex','Finishing'=>'eyelets'], ['quantity'=>5,'tax_percent'=>15,'addon_ids'=>[$banner->addons()->where('name','Eyelets (per m²)')->first()->id]]);
        QuotationItem::buildFor($q1, $flyer, ['quantity'=>1000], ['quantity'=>1000]);
        $q1->recalculate();
        $ord1 = $q1->convertToOrder();

        // Order 2: Dashen Brewery – sticker & stamp
        $q2 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[1]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','valid_until'=>now()->addDays(5)->toDateString(),'created_by'=>$owner->id]);
        QuotationItem::buildFor($q2, $sticker, ['width'=>1.5,'height'=>0.6,'quantity'=>20,'Material'=>'vinyl'], ['quantity'=>20,'tax_percent'=>15]);
        QuotationItem::buildFor($q2, $stamp,   ['quantity'=>3,'Stamp size'=>'large (58×22mm)','Wording'=>'DASHEN BREWERY PLC','Ink color'=>'blue'], ['quantity'=>3]);
        $q2->recalculate();
        $ord2 = $q2->convertToOrder();

        // Order 3: Mekdes – business cards
        $q3 = Quotation::create(['branch_id'=>$bolebrBranch->id,'customer_id'=>$customers[2]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','valid_until'=>now()->addDays(10)->toDateString(),'created_by'=>$owner->id]);
        QuotationItem::buildFor($q3, $bizCard, ['quantity'=>250,'Paper type'=>'glossy','Sides'=>'double-sided'], ['quantity'=>250]);
        $q3->recalculate();
        $ord3 = $q3->convertToOrder();

        // Order 4: Bethel School – flyers + banners
        $q4 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[3]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','created_by'=>$owner->id]);
        QuotationItem::buildFor($q4, $flyer,  ['quantity'=>500], ['quantity'=>500]);
        QuotationItem::buildFor($q4, $banner, ['width'=>2,'height'=>1,'quantity'=>2,'Material'=>'flex'], ['quantity'=>2,'tax_percent'=>15]);
        $q4->recalculate();
        $ord4 = $q4->convertToOrder();

        // Order 5: Robel – T-shirt (pending)
        $q5 = Quotation::create(['branch_id'=>$bolebrBranch->id,'customer_id'=>$customers[4]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'draft','created_by'=>$owner->id]);
        QuotationItem::buildFor($q5, $tshirt, ['quantity'=>20,'variant_rate'=>250], ['quantity'=>20]);
        $q5->recalculate();

        // ── Design tasks for banner orders ────────────────────────────────
        $bannerItem1 = $ord1->items()->where('service_id',$banner->id)->first();
        if ($bannerItem1) {
            $task1 = DesignTask::create(['order_item_id'=>$bannerItem1->id,'title'=>'Zemen Bank 3×1.5m banner artwork','brief'=>'Blue & gold brand colors. Include Zemen logo and tagline.','status'=>'approved','due_date'=>now()->addDays(2)->toDateString()]);
            $task1->designers()->attach($designer->id);
            $file1 = DesignFile::create(['design_task_id'=>$task1->id,'title'=>'zemen-banner-master']);
            $file1->refresh();
            $ver1 = new DesignFileVersion(['path'=>'seed/zemen-banner-v1.pdf','original_name'=>'zemen-banner-v1.pdf','mime_type'=>'application/pdf','size'=>0,'uploaded_by'=>$designer->id]);
            $ver1->design_file_id = $file1->id;
            $file1->addVersion($ver1);
            $file1->recordApproval($ver1, 'approved', $owner, 'Looks great, approved for print.');
        }

        // ── Production – advance one job ──────────────────────────────────
        $job1 = $ord1->items()->first()?->productionJobs()->first();
        if ($job1) {
            StockService::postMovement(item:$flex, type:'consumption', quantity:2, from:$mainWarehouse, source:$job1, note:'Flex for Zemen banner job');
            $job1->start();
            $stage = $job1->stages()->where('status','in_progress')->first()
                  ?? $job1->stages()->where('status','pending')->orderBy('sequence')->first();
            if ($stage) {
                $stage->transition('completed');
            }
            $job1->recordOutput(5);
            WastageService::record(job:$job1, wastedQuantity:0.15, unit:'roll', category:'normal', item:$flex, warehouse:$mainWarehouse, reasonCode:'trimming', expectedWastage:0.1);
        }

        // ── Invoices & payments ───────────────────────────────────────────
        $inv1 = SalesInvoice::issueFor($ord1);
        CustomerPayment::record($customers[0], round($inv1->total * 0.6, 2), 'bank', $inv1, 'ZB-TRF-20250601');

        $inv2 = SalesInvoice::issueFor($ord2);
        CustomerPayment::record($customers[1], $inv2->total, 'cash', $inv2, 'CASH-RCP-001');

        // ── Expenses ──────────────────────────────────────────────────────
        $rentCat = ExpenseCategory::create(['name' => 'Rent']);
        $utilCat = ExpenseCategory::create(['name' => 'Utilities']);
        $transCat= ExpenseCategory::create(['name' => 'Transport']);
        Expense::create(['expense_category_id'=>$rentCat->id, 'branch_id'=>$mainBranch->id,  'description'=>'Workshop rent – June','amount'=>18000,'spent_on'=>now()->toDateString()]);
        Expense::create(['expense_category_id'=>$utilCat->id, 'branch_id'=>$mainBranch->id,  'description'=>'Electricity – June', 'amount'=>4200, 'spent_on'=>now()->toDateString()]);
        Expense::create(['expense_category_id'=>$transCat->id,'branch_id'=>$bolebrBranch->id,'description'=>'Delivery fuel',      'amount'=>1800, 'spent_on'=>now()->toDateString()]);

        $this->command->info('  ✓ Aman Printing Press done.');
    }

    // =========================================================================
    //  KALEB PRINTING PRESS
    // =========================================================================
    private function seedKalebPrinting(): void
    {
        $this->command->info('Seeding Kaleb Printing Press...');

        // ── Press ──────────────────────────────────────────────────────────
        $press = PrintingPress::create([
            'name'         => 'Kaleb Printing Press',
            'slug'         => 'kaleb-printing',
            'code'         => 'KALEB',
            'status'       => 'active',
            'contact_name' => 'Kaleb Habtamu',
            'phone'        => '+251911200002',
            'email'        => 'info@kalebprinting.test',
            'address'      => 'Bole Sub-city, Addis Ababa',
            'currency'     => 'ETB',
            'timezone'     => 'Africa/Addis_Ababa',
        ]);

        app(TenantContext::class)->setPressId($press->id);

        // ── Branches & departments ─────────────────────────────────────────
        $mainBranch = Branch::create(['name' => 'Bole Main Branch', 'code' => 'BOL-M']);
        $piassaBranch = Branch::create(['name' => 'Piassa Branch',  'code' => 'PIA']);

        foreach (['Sales', 'Design', 'Production', 'Store', 'Finance'] as $d) {
            Department::create(['name' => $d]);
        }

        $mainWarehouse = Warehouse::create(['name' => 'Bole Warehouse',   'code' => 'KWH-01', 'branch_id' => $mainBranch->id]);
        $piaWarehouse  = Warehouse::create(['name' => 'Piassa Warehouse', 'code' => 'KWH-02', 'branch_id' => $piassaBranch->id]);

        // ── Users / Staff ──────────────────────────────────────────────────
        $users = $this->createStaff($press, $mainBranch, [
            ['Kaleb Habtamu',  'kaleb.owner@phms.test',     'owner'],
            ['Nardos Fekadu',  'kaleb.sales@phms.test',      'sales'],
            ['Biniam Girma',   'kaleb.designer@phms.test',   'designer'],
            ['Abebe Worku',    'kaleb.production@phms.test', 'production_manager'],
            ['Selam Tadesse',  'kaleb.store@phms.test',      'storekeeper'],
            ['Eden Tesfaye',   'kaleb.cashier@phms.test',    'cashier'],
            ['Kibrom Alemu',   'kaleb.accountant@phms.test', 'accountant'],
        ]);

        $owner      = $users['kaleb.owner@phms.test'];
        $designer   = $users['kaleb.designer@phms.test'];
        $production = $users['kaleb.production@phms.test'];

        // ── Units ──────────────────────────────────────────────────────────
        $units = $this->createUnits();

        // ── Service catalogue ─────────────────────────────────────────────
        $bookCat   = ServiceCategory::create(['name' => 'Books & Publishing']);
        $largeFmt  = ServiceCategory::create(['name' => 'Large-format']);
        $labelCat  = ServiceCategory::create(['name' => 'Labels & Packaging']);
        $promoCat  = ServiceCategory::create(['name' => 'Promotional Items']);

        $bookWf = $this->createWorkflow('Book Workflow', [
            'Pre-press / Proof', 'Customer Approval', 'Cover Printing',
            'Body Printing', 'Folding & Binding', 'QC', 'Delivery',
        ]);
        $largeWf = $this->createWorkflow('Large-format Workflow', [
            'Design', 'Approval', 'RIP / Pre-press', 'Printing', 'Finishing', 'QC', 'Delivery',
        ]);
        $labelWf = $this->createWorkflow('Label Workflow', [
            'Design', 'Proof', 'Die-cut', 'QC', 'Packaging',
        ]);

        $booklet = Service::create([
            'service_category_id'  => $bookCat->id,
            'name'                 => 'Booklet / Catalogue Printing',
            'code'                 => 'BOOK-CAT',
            'pricing_method'       => 'page_side',
            'rate'                 => 1.8,
            'setup_fee'            => 500,
            'minimum_charge'       => 800,
            'approval_policy'      => 'both',
            'design_required'      => true,
            'workflow_template_id' => $bookWf->id,
            'description'          => 'Pages × Sides × Copies × rate + setup.',
        ]);
        ServiceField::create(['service_id'=>$booklet->id,'label'=>'Pages',      'field_type'=>'number','required'=>true, 'display_order'=>1]);
        ServiceField::create(['service_id'=>$booklet->id,'label'=>'Color sides', 'field_type'=>'number','required'=>true, 'display_order'=>2]);
        ServiceField::create(['service_id'=>$booklet->id,'label'=>'Paper',       'field_type'=>'select','options'=>['80gsm','100gsm','130gsm couche'],'display_order'=>3]);
        ServiceField::create(['service_id'=>$booklet->id,'label'=>'Binding',     'field_type'=>'select','options'=>['saddle stitch','perfect bind','spiral'],'display_order'=>4]);

        $rollUp = Service::create([
            'service_category_id'  => $largeFmt->id,
            'name'                 => 'Roll-up Banner',
            'code'                 => 'RUP-BAN',
            'pricing_method'       => 'fixed',
            'rate'                 => 1200,
            'minimum_charge'       => 1200,
            'approval_policy'      => 'manager',
            'design_required'      => true,
            'workflow_template_id' => $largeWf->id,
        ]);
        ServiceAddon::create(['name'=>'Stand included','price_type'=>'fixed','amount'=>350,'service_id'=>$rollUp->id]);

        $poster = Service::create([
            'service_category_id'  => $largeFmt->id,
            'name'                 => 'Large Poster (A0–A2)',
            'code'                 => 'POST-LG',
            'pricing_method'       => 'area_qty',
            'rate'                 => 190,
            'approval_policy'      => 'none',
            'design_required'      => false,
            'workflow_template_id' => $largeWf->id,
        ]);

        $label = Service::create([
            'service_category_id'  => $labelCat->id,
            'name'                 => 'Product Label (self-adhesive)',
            'code'                 => 'LBL-SA',
            'pricing_method'       => 'per_item',
            'rate'                 => 1.2,
            'minimum_charge'       => 300,
            'approval_policy'      => 'manager',
            'design_required'      => true,
            'workflow_template_id' => $labelWf->id,
        ]);
        ServiceField::create(['service_id'=>$label->id,'label'=>'Label size','field_type'=>'select','options'=>['50×30mm','80×50mm','100×70mm','custom'],'required'=>true,'display_order'=>1]);
        ServiceField::create(['service_id'=>$label->id,'label'=>'Material',  'field_type'=>'select','options'=>['white vinyl','kraft','transparent','glossy paper'],'display_order'=>2]);

        $calendar = Service::create([
            'service_category_id'  => $promoCat->id,
            'name'                 => 'Wall Calendar (13 pages)',
            'code'                 => 'CAL-13',
            'pricing_method'       => 'per_item',
            'rate'                 => 85,
            'minimum_charge'       => 850,
            'approval_policy'      => 'both',
            'design_required'      => true,
        ]);

        // ── Inventory ─────────────────────────────────────────────────────
        $mediaCat = InventoryCategory::create(['name' => 'Media & Paper']);
        $inkCat   = InventoryCategory::create(['name' => 'Ink & Toner']);
        $bindCat  = InventoryCategory::create(['name' => 'Binding Materials']);

        $coatPaper = InventoryItem::create(['inventory_category_id'=>$mediaCat->id,'sku'=>'KAL-CP130','name'=>'130gsm coated sheet','material_type'=>'raw','base_unit'=>'sheet','reorder_level'=>500]);
        $a4Paper   = InventoryItem::create(['inventory_category_id'=>$mediaCat->id,'sku'=>'KAL-A480G', 'name'=>'A4 80gsm sheet',   'material_type'=>'raw','base_unit'=>'sheet','reorder_level'=>1000]);
        $inkK      = InventoryItem::create(['inventory_category_id'=>$inkCat->id,  'sku'=>'KAL-INK-K', 'name'=>'Black ink 1L',     'material_type'=>'consumable','base_unit'=>'ltr','reorder_level'=>8]);
        $inkY      = InventoryItem::create(['inventory_category_id'=>$inkCat->id,  'sku'=>'KAL-INK-Y', 'name'=>'Yellow ink 1L',    'material_type'=>'consumable','base_unit'=>'ltr','reorder_level'=>5]);
        $spiral    = InventoryItem::create(['inventory_category_id'=>$bindCat->id, 'sku'=>'KAL-SPR',   'name'=>'Spiral bind coil', 'material_type'=>'consumable','base_unit'=>'pcs','reorder_level'=>50]);

        StockService::postMovement(item:$coatPaper,type:'receipt',quantity:2000,to:$mainWarehouse,unitCost:16);
        StockService::postMovement(item:$a4Paper,  type:'receipt',quantity:5000,to:$mainWarehouse,unitCost:9);
        StockService::postMovement(item:$inkK,     type:'receipt',quantity:40,  to:$mainWarehouse,unitCost:420);
        StockService::postMovement(item:$inkY,     type:'receipt',quantity:20,  to:$mainWarehouse,unitCost:420);
        StockService::postMovement(item:$spiral,   type:'receipt',quantity:200, to:$mainWarehouse,unitCost:12);

        // ── Supplier ──────────────────────────────────────────────────────
        $supplier = Supplier::create([
            'name'          => 'Capital Print Supplies',
            'phone'         => '+251911888002',
            'email'         => 'orders@capsupply.test',
            'payment_terms' => 'Net 30',
        ]);

        // ── Customers ─────────────────────────────────────────────────────
        $customers = [
            Customer::create(['code'=>'KAL-C001','type'=>'organization','name'=>'Awash Insurance','company'=>'Awash Insurance S.C.','phone'=>'+251115510011','email'=>'pr@awashins.test','tax_id'=>'TIN-20031']),
            Customer::create(['code'=>'KAL-C002','type'=>'organization','name'=>'Ethiopian Airlines','company'=>'Ethiopian Airlines Group','phone'=>'+251115170000','email'=>'mkt@ethiopianairlines.test']),
            Customer::create(['code'=>'KAL-C003','type'=>'individual', 'name'=>'Tsion Bekele','phone'=>'+251933112233','email'=>'tsion.b@gmail.test']),
            Customer::create(['code'=>'KAL-C004','type'=>'organization','name'=>'Addis Chamber','company'=>'Addis Ababa Chamber of Commerce','phone'=>'+251115155055']),
            Customer::create(['code'=>'KAL-C005','type'=>'individual', 'name'=>'Henok Tesfaye','phone'=>'+251944223344']),
        ];

        CustomerContact::create(['customer_id'=>$customers[0]->id,'name'=>'Ato Samuel','phone'=>'+251911100301','role'=>'Brand Manager']);
        CustomerContact::create(['customer_id'=>$customers[1]->id,'name'=>'W/ro Marta', 'phone'=>'+251911100302','role'=>'Procurement']);

        // ── Quotations → Orders ───────────────────────────────────────────

        // Order 1: Awash Insurance – booklets
        $q1 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[0]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','valid_until'=>now()->addDays(10)->toDateString(),'created_by'=>$owner->id]);
        QuotationItem::buildFor($q1, $booklet, ['pages'=>32,'Color sides'=>2,'copies'=>200,'Paper'=>'130gsm couche','Binding'=>'saddle stitch'], ['quantity'=>200,'tax_percent'=>15]);
        QuotationItem::buildFor($q1, $label,   ['quantity'=>1000,'Label size'=>'80×50mm','Material'=>'glossy paper'], ['quantity'=>1000,'tax_percent'=>15]);
        $q1->recalculate();
        $ord1 = $q1->convertToOrder();

        // Order 2: Ethiopian Airlines – roll-ups
        $q2 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[1]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','valid_until'=>now()->addDays(7)->toDateString(),'created_by'=>$owner->id]);
        QuotationItem::buildFor($q2, $rollUp,  ['quantity'=>10], ['quantity'=>10,'addon_ids'=>[$rollUp->addons()->first()->id]]);
        QuotationItem::buildFor($q2, $poster,  ['width'=>0.84,'height'=>1.19,'quantity'=>30,'Material'=>'coated'], ['quantity'=>30]);
        $q2->recalculate();
        $ord2 = $q2->convertToOrder();

        // Order 3: Tsion – calendar
        $q3 = Quotation::create(['branch_id'=>$piassaBranch->id,'customer_id'=>$customers[2]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'accepted','created_by'=>$owner->id]);
        QuotationItem::buildFor($q3, $calendar, ['quantity'=>50], ['quantity'=>50]);
        $q3->recalculate();
        $ord3 = $q3->convertToOrder();

        // Order 4: Addis Chamber – booklet + roll-up (draft)
        $q4 = Quotation::create(['branch_id'=>$mainBranch->id,'customer_id'=>$customers[3]->id,'number'=>NumberSequenceService::next('quotation','QTN-'),'status'=>'draft','created_by'=>$owner->id]);
        QuotationItem::buildFor($q4, $booklet, ['pages'=>48,'Color sides'=>4,'copies'=>300,'Paper'=>'100gsm','Binding'=>'perfect bind'], ['quantity'=>300,'tax_percent'=>15]);
        $q4->recalculate();

        // ── Design task for booklet ────────────────────────────────────────
        $bookItem = $ord1->items()->where('service_id',$booklet->id)->first();
        if ($bookItem) {
            $task = DesignTask::create(['order_item_id'=>$bookItem->id,'title'=>'Awash Insurance 32-page brochure','brief'=>'Company profile booklet. 32 pages, 2-color, A4.','status'=>'in_design','due_date'=>now()->addDays(3)->toDateString()]);
            $task->designers()->attach($designer->id);
        }

        // ── Design + approval for roll-up so production can start ───────
        $rollUpItem = $ord2->items()->where('service_id',$rollUp->id)->first();
        if ($rollUpItem) {
            $taskRU = DesignTask::create(['order_item_id'=>$rollUpItem->id,'title'=>'Ethiopian Airlines roll-up artwork','brief'=>'10 roll-up banners, standard ET branding.','status'=>'approved','due_date'=>now()->addDay()->toDateString()]);
            $taskRU->designers()->attach($designer->id);
            $fileRU = DesignFile::create(['design_task_id'=>$taskRU->id,'title'=>'et-rollup-master']);
            $fileRU->refresh();
            $verRU = new DesignFileVersion(['path'=>'seed/et-rollup-v1.pdf','original_name'=>'et-rollup-v1.pdf','mime_type'=>'application/pdf','size'=>0,'uploaded_by'=>$designer->id]);
            $verRU->design_file_id = $fileRU->id;
            $fileRU->addVersion($verRU);
            $fileRU->recordApproval($verRU, 'approved', $owner, 'Approved for production.');
        }

        // ── Production – advance roll-up job ─────────────────────────────
        $job = $ord2->items()->where('service_id',$rollUp->id)->first()?->productionJobs()->first();
        if ($job) {
            StockService::postMovement(item:$coatPaper,type:'consumption',quantity:100,from:$mainWarehouse,source:$job,note:'Paper for Ethiopian Airlines roll-up');
            $job->start();
            $stage = $job->stages()->where('status','in_progress')->first()
                  ?? $job->stages()->where('status','pending')->orderBy('sequence')->first();
            if ($stage) { $stage->transition('completed'); }
            $job->recordOutput(10);
        }

        // ── Invoices & payments ───────────────────────────────────────────
        $inv1 = SalesInvoice::issueFor($ord1);
        CustomerPayment::record($customers[0], $inv1->total, 'bank', $inv1, 'AWI-TRF-20250602');

        $inv2 = SalesInvoice::issueFor($ord2);
        CustomerPayment::record($customers[1], round($inv2->total * 0.5, 2), 'bank', $inv2, 'ET-TRF-20250602');

        // ── Expenses ──────────────────────────────────────────────────────
        $rentCat = ExpenseCategory::create(['name' => 'Rent']);
        $utilCat = ExpenseCategory::create(['name' => 'Utilities']);
        Expense::create(['expense_category_id'=>$rentCat->id,'branch_id'=>$mainBranch->id,  'description'=>'Bole office rent – June','amount'=>22000,'spent_on'=>now()->toDateString()]);
        Expense::create(['expense_category_id'=>$utilCat->id,'branch_id'=>$mainBranch->id,  'description'=>'Electricity – June',      'amount'=>5500, 'spent_on'=>now()->toDateString()]);
        Expense::create(['expense_category_id'=>$utilCat->id,'branch_id'=>$piassaBranch->id,'description'=>'Internet – June',          'amount'=>1200, 'spent_on'=>now()->toDateString()]);

        $this->command->info('  ✓ Kaleb Printing Press done.');
    }

    // =========================================================================
    //  HELPERS
    // =========================================================================
    private function createStaff(PrintingPress $press, Branch $branch, array $members): array
    {
        $map = [];
        foreach ($members as [$name, $email, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password']
            );
            PressMembership::firstOrCreate(
                ['user_id' => $user->id, 'printing_press_id' => $press->id],
                ['role' => $role, 'branch_id' => $branch->id, 'is_default' => true]
            );
            $map[$email] = $user;
        }
        return $map;
    }

    private function createUnits(): array
    {
        $defs = [
            ['Piece',        'pcs',   'quantity'],
            ['Sheet',        'sheet', 'quantity'],
            ['Roll',         'roll',  'length'],
            ['Meter',        'm',     'length'],
            ['Square meter', 'm2',    'area'],
            ['Kilogram',     'kg',    'weight'],
            ['Liter',        'ltr',   'volume'],
        ];
        $map = [];
        foreach ($defs as [$name, $symbol, $dimension]) {
            $unit = \App\Models\Unit::withoutGlobalScopes()
                ->where('symbol', $symbol)
                ->where('printing_press_id', TenantContext::id())
                ->first();
            if (!$unit) {
                $unit = \App\Models\Unit::create(['name'=>$name,'symbol'=>$symbol,'dimension'=>$dimension]);
            }
            $map[$symbol] = $unit;
        }
        return $map;
    }

    private function createWorkflow(string $name, array $stages): WorkflowTemplate
    {
        $wf = WorkflowTemplate::create(['name' => $name]);
        foreach ($stages as $i => $stage) {
            WorkflowStage::create(['workflow_template_id'=>$wf->id,'name'=>$stage,'sequence'=>$i+1]);
        }
        return $wf;
    }
}
