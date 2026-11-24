<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon; // add at top with other use statements

class CompanyController extends Controller
{
    /**
     * Show the company register page
     */
    public function index()
    {
         $adminId = Session::get('adminId');
        if (! $adminId) {
            return redirect()->route('login.form')->withErrors(['Please login first.']);
        }
        return view('pages.company_register');
    }

    public function add()
    {
        $adminId = Session::get('adminId');
        if (! $adminId) {
            return redirect()->route('login.form')->withErrors(['Please login first.']);
        }
        return view('pages.add_company');
    }

    /**
     * Return JSON data for DataTables
     */
    public function data(Request $request)
    {
        // Validate incoming DT params (basic)
        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = $length > 0 ? $length : 10;

        // Columns mapping: client-side data key => db column
        $columnsMap = [
            0 => 'id',               // SR No column uses id for ordering fallback
            1 => 'companyName',
            2 => 'pincode',
            3 => 'contactNo',
            4 => 'gmail',
            5 => 'registrationDate',
            6 => 'expiryDate',
            7 => 'companySize',
        ];

        // Columns that can be searched textually
        $searchableCols = [
            'companyName','companyAddress','pincode','contactNo','whatsappNo','gmail','companySize'
        ];

        // Base query (select only needed columns + formatted dates)
        $selectRaw = implode(', ', [
            'id',
            'companyName',
            'companyAddress',
            'pincode',
            'contactNo',
            'whatsappNo',
            'gmail',
            "DATE_FORMAT(birthDate, '%d-%m-%Y') as birthDate",
            "DATE_FORMAT(registrationDate, '%d-%m-%Y') as registrationDate",
            "DATE_FORMAT(expiryDate, '%d-%m-%Y') as expiryDate",
            'companySize'
        ]);

        $baseQuery = DB::table('company')
            ->selectRaw($selectRaw)
            ->where('delete', false);

        // Clone for counts BEFORE adding search / order / limit
        $totalRecords = (int) DB::table('company')->where('delete', false)->count();

        // Apply search if present
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $baseQuery->where(function ($q) use ($searchValue, $searchableCols) {
                foreach ($searchableCols as $col) {
                    $q->orWhere($col, 'like', "%{$searchValue}%");
                }
                // allow searching by formatted dates (dd-mm-yyyy)
                $q->orWhereRaw("DATE_FORMAT(registrationDate,'%d-%m-%Y') LIKE ?", ["%{$searchValue}%"]);
                $q->orWhereRaw("DATE_FORMAT(expiryDate,'%d-%m-%Y') LIKE ?", ["%{$searchValue}%"]);
                $q->orWhereRaw("DATE_FORMAT(birthDate,'%d-%m-%Y') LIKE ?", ["%{$searchValue}%"]);
            });
        }

        // Count after filtering
        $filteredRecords = (int) $baseQuery->count();

        // Ordering
        $orderColIndex = $request->input('order.0.column', null);
        $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($orderColIndex !== null && isset($columnsMap[$orderColIndex])) {
            $orderCol = $columnsMap[$orderColIndex];

            // If ordering by a formatted date column, order by the actual DB column (not the formatted alias)
            if (in_array($orderCol, ['registrationDate','expiryDate','birthDate'])) {
                $orderByColumn = $orderCol; // DB has these real columns
            } elseif ($orderCol === 'id' || in_array($orderCol, ['companyName','pincode','contactNo','gmail','companySize'])) {
                $orderByColumn = $orderCol;
            } else {
                $orderByColumn = 'id';
            }
        } else {
            $orderByColumn = 'id';
            $orderDir = 'desc';
        }

        $baseQuery->orderBy($orderByColumn, $orderDir);

        // Pagination
        $rows = $baseQuery
            ->offset($start)
            ->limit($length)
            ->get();

        // Map results (DataTables expects array of objects)
        $data = $rows->map(function ($r, $index) use ($start) {
            return [
                'id' => $r->id,
                'companyName' => $r->companyName,
                'companyAddress' => $r->companyAddress,
                'pincode' => $r->pincode,
                'contactNo' => $r->contactNo,
                'whatsappNo' => $r->whatsappNo,
                'gmail' => $r->gmail,
                'birthDate' => $r->birthDate ?: null,
                'registrationDate' => $r->registrationDate ?: null,
                'expiryDate' => $r->expiryDate ?: null,
                'companySize' => $r->companySize,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }
  
    public function store(Request $request)
    {

        $data = $request->only([
            'companyName','companyAddress','countryId','stateId','cityId','pincode',
            'contactNo','whatsappNo','gmail','birthDate','registrationDate','expiryDate',
            'companySize','GSTNo','panNo','purchasePrefix','salesPrefix','quotationPrefix',
            'orderPrefix','bookingPrefix','docketPrefix','cashPaymentPrefix','cashReceptPrefix',
            'bankPaymentPrefix','bankReceptPrefix','invoicePrefix','journalPrefix','vehicleSrPrefix',
            'workshopPurchasePrefix','jobCardPrefix','password','invoiceType',
            'businessType','moduleType','rtoPosition','purchaseBillSerial'
        ]);
 
       $data['moduleType'] = $request->filled('moduleType')
        ? implode(',', (array) $request->moduleType)
        : null;
        $data['invoiceType'] = $request->invoiceType ? 1 : 0;

        // Allowed values only, default Individual Series
        $data['purchaseBillSerial'] = in_array($request->purchaseBillSerial, ['Individual Series', 'Common Series'])
            ? $request->purchaseBillSerial
            : 'Individual Series';

        // Normalize empty date strings to null
        foreach (['birthDate','registrationDate','expiryDate'] as $d) {
            if (!empty($data[$d])) {
                // accept dd-mm-yyyy or yyyy-mm-dd
                try {
                    $data[$d] = Carbon::createFromFormat('d-m-Y', $data[$d])->toDateString();
                } catch (\Exception $e) {
                    // assume yyyy-mm-dd or already in DB format
                    $data[$d] = $data[$d];
                }
            } else {
                $data[$d] = null;
            }
        }

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $company = Company::create($data);

        return response()->json(['status' => 'success', 'message' => 'Company Created', 'company' => $company]);
    }

    /**
     * Return company data for edit (AJAX GET)
     */
    public function edit($id)
    {
        $companyData = Company::findOrFail($id);

        return view('pages.add_company', compact('companyData'));
    }

    /**
     * Update company (AJAX PUT)
     */
    public function update(Request $request, $id)
    {

        $company = Company::findOrFail($id);

        $data = $request->only([
            'companyName','companyAddress','countryId','stateId','cityId','pincode',
            'contactNo','whatsappNo','gmail','birthDate','registrationDate','expiryDate',
            'companySize','GSTNo','panNo','purchasePrefix','salesPrefix','quotationPrefix',
            'orderPrefix','bookingPrefix','docketPrefix','cashPaymentPrefix','cashReceptPrefix',
            'bankPaymentPrefix','bankReceptPrefix','invoicePrefix','journalPrefix','vehicleSrPrefix',
            'workshopPurchasePrefix','jobCardPrefix','password','invoiceType',
            'businessType','moduleType','rtoPosition','purchaseBillSerial'
        ]);

        // MODULE TYPE FIX
        if ($request->filled('moduleType')) {
            $data['moduleType'] = is_array($request->moduleType)
                ? implode(',', $request->moduleType)
                : $request->moduleType;
        } else {
            $data['moduleType'] = null;
        }

        $data['invoiceType'] = $request->invoiceType ? 1 : 0;

        // Allowed values only, default Individual Series
        $data['purchaseBillSerial'] = in_array($request->purchaseBillSerial, ['Individual Series', 'Common Series'])
            ? $request->purchaseBillSerial
            : 'Individual Series';

        // Normalize dates same as store
        foreach (['birthDate','registrationDate','expiryDate'] as $d) {
            if (!empty($data[$d])) {
                try {
                    $data[$d] = Carbon::createFromFormat('d-m-Y', $data[$d])->toDateString();
                } catch (\Exception $e) {
                    // assume yyyy-mm-dd
                    $data[$d] = $data[$d];
                }
            } else {
                $data[$d] = null;
            }
        }

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']); // do not clear password on empty
        }

        $company->update($data);

        return response()->json(['status' => 'success', 'message' => 'Company Updated', 'company' => $company]);
    }

    /**
     * soft-delete toggle
     */
    public function destroy($id)
    {
        $company = Company::findOrFail($id);
        $company->delete = true;
        $company->save();

        return response()->json(['status' => 'ok', 'message' => 'Company deleted']);
    }

     public function countries()
    {
        // expecting table 'countries' with id,name
        $countries = DB::table('country')->select('id','name')->orderBy('name')->get();
        return response()->json($countries);
    }

    /**
     * Return states for a country
     */
    public function states($countryId)
    {
        $states = DB::table('state')
            ->where('countryId', $countryId)
            ->select('id','stateName')
            ->orderBy('stateName')
            ->get();
        return response()->json($states);
    }

    /**
     * Return cities for a state
     */
    public function cities($stateId)
    {
        $cities = DB::table('city')
            ->where('stateId', $stateId)
            ->select('id','cityName')
            ->orderBy('cityName')
            ->get();
        return response()->json($cities);
    }
}
