<!-- sidebar -->
<section
    class="rs-sidebar-wrapper sidebar-area w-[307px] bg-white col-span-2 border-r border-[#E2E6EA] fixed left-0 top-0 z-[99] h-full overflow-y-auto">

    <!-- sidebar-header -->
    <div
        class="header md:h-[68px] px-4 py-2 border-b border-[#E2E6EA] flex flex-col justify-center sticky top-0 z-10 bg-white relative">
        <div class="logo">
            @php
                $sidebarLogo =
                    $generalSetting?->logo ??
                    asset('admin/assets/img/logo/conslogo.png');
                $sidebarFavicon = $generalSetting?->favicon ?: asset('admin/assets/img/fav-icon/cons.png');
                $brandName =
                    $companyProfile?->company_name ?: $generalSetting?->website_name ?: __('CapitalIcon Construction');
            @endphp
            <a href="#" class="side-bar-logo flex items-center relative">
                <img class="absolute left-0 big-logo max-w-[170px] max-h-[46px] object-contain" src="{{ $sidebarLogo }}"
                    alt="{{ $brandName }}">
                <img class="absolute right-[-70px] small-logo max-h-[36px] object-contain" src="{{ $sidebarFavicon }}" alt="{{ $brandName }}">
            </a>
            <div
                class="sidebar_close_icon absolute right-2 top-2 w-7 h-7 rounded-[4px] border border-[#FF6A00] text-[#FF6A00] flex items-center justify-center hidden">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
    </div>

    <!-- sidebar-main-content -->
    <div class="main-content px-3 py-2.5 flex flex-col min-h-[calc(100vh-68px)]">
        @php
            $sidebarUser = auth()->user();
            $isSuperAdministrator = $sidebarUser?->isSuperAdministrator() ?? false;
            $canAccessProjects = $isSuperAdministrator || $sidebarUser?->can('admin.projects.index');
            $canAccessSites = $isSuperAdministrator || $sidebarUser?->can('admin.sites.index');
            $canAccessSiteAssignments = $isSuperAdministrator || $sidebarUser?->can('admin.sites.assignments');
            $canAccessSiteOverview = $isSuperAdministrator || $sidebarUser?->can('admin.sites.overview');
            $canAccessProgress = $isSuperAdministrator || $sidebarUser?->can('admin.progress-reports.index');
            $canAccessDocuments = $isSuperAdministrator || $sidebarUser?->can('admin.documents.index');
            $canAccessDocumentFolders = $isSuperAdministrator || $sidebarUser?->can('admin.documents.folders.index');
            $canAccessDocumentCategories = $isSuperAdministrator || $sidebarUser?->can('admin.documents.categories.index');
            $canAccessMediaLibrary = $isSuperAdministrator || $sidebarUser?->can('admin.media-library.index');
            $canAccessInventoryCategories = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.categories.index');
            $canAccessInventoryUnits = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.units.index');
            $canAccessInventoryMaterials = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.materials.index');
            $canAccessInventorySuppliers = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.suppliers.index');
            $canAccessInventoryStocks = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.stocks.index');
            $canAccessInventoryTransactions = $isSuperAdministrator || $sidebarUser?->can('admin.inventory.transactions.index');
            $canAccessStockAlerts = $isSuperAdministrator || $sidebarUser?->can('admin.stock-alerts.index');
            $canAccessStockAdjustments = $isSuperAdministrator || $sidebarUser?->can('admin.stock-adjustments.index');
            $canAccessMaterialIssuance = $isSuperAdministrator || $sidebarUser?->can('admin.material-issuances.index');
            $canAccessMaterialTransfers = $isSuperAdministrator || $sidebarUser?->can('admin.material-transfers.index');
            $canAccessPurchaseReorders = $isSuperAdministrator || $sidebarUser?->can('admin.purchasing.reorders.index');
            $canAccessPurchaseReceipts = $isSuperAdministrator || $sidebarUser?->can('admin.purchasing.receipts.index');
            $canAccessPurchaseReturns = $isSuperAdministrator || $sidebarUser?->can('admin.purchasing.returns.index');
            $canAccessEquipmentAssets = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.assets.index');
            $canAccessEquipmentAssignments = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.assignments.index');
            $canAccessEquipmentMovements = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.movements.index');
            $canAccessEquipmentCategories = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.categories.index');
            $canAccessEquipmentMaintenancePlans = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.maintenance-plans.index');
            $canAccessEquipmentMaintenance = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.maintenance.index');
            $canAccessApprovalInbox = $isSuperAdministrator || $sidebarUser?->can('admin.approvals.inbox.index');
            $canAccessApprovalRequests = $isSuperAdministrator || $sidebarUser?->can('admin.approvals.requests.index');
            $canAccessApprovalWorkflows = $isSuperAdministrator || $sidebarUser?->can('admin.approvals.workflows.index');
            $canAccessDepartments = $isSuperAdministrator || $sidebarUser?->can('admin.departments.index');
            $canAccessDesignations = $isSuperAdministrator || $sidebarUser?->can('admin.designations.index');
            $canAccessEmployees = $isSuperAdministrator || $sidebarUser?->can('admin.employees.index');
            $canAccessAttendanceShifts = $isSuperAdministrator || $sidebarUser?->can('admin.attendance.shifts.index');
            $canAccessAttendanceRecords = $isSuperAdministrator || $sidebarUser?->can('admin.attendance.records.index');
            $canAccessAttendanceReports = $isSuperAdministrator || $sidebarUser?->can('admin.attendance.reports.index');
            $canAccessOccupancyAllocations = $isSuperAdministrator || $sidebarUser?->can('admin.occupancy.allocations.index');
            $canAccessOccupants = $isSuperAdministrator || $sidebarUser?->can('admin.occupancy.occupants.index');
            $canAccessOccupancySiteBreakdownReport = $isSuperAdministrator || $sidebarUser?->can('admin.occupancy.reports.site-breakdown.index');
            $canAccessOccupancyAllocationHistoryReport = $isSuperAdministrator || $sidebarUser?->can('admin.occupancy.reports.allocation-history.index');
            $canAccessOccupancyReports = $canAccessOccupancySiteBreakdownReport || $canAccessOccupancyAllocationHistoryReport;
            $canAccessSubcontractorMaster = $isSuperAdministrator || $sidebarUser?->can('admin.subcontractors.subcontractors.index');
            $canAccessSubcontractorContracts = $isSuperAdministrator || $sidebarUser?->can('admin.subcontractors.contracts.index');
            $canAccessSubcontractorCertificates = $isSuperAdministrator || $sidebarUser?->can('admin.subcontractors.certificates.index');
            $canAccessSubcontractorStatements = $isSuperAdministrator || $sidebarUser?->can('admin.subcontractors.statements.index');
            $canAccessSubcontractors = $canAccessSubcontractorMaster || $canAccessSubcontractorContracts || $canAccessSubcontractorCertificates || $canAccessSubcontractorStatements;
            $canAccessLabourers = $isSuperAdministrator || $sidebarUser?->can('admin.labour.labourers.index');
            $canAccessLabourAttendance = $isSuperAdministrator || $sidebarUser?->can('admin.labour.attendances.index');
            $canAccessLabourPayroll = $isSuperAdministrator || $sidebarUser?->can('admin.labour.payrolls.index');
            $canAccessLabour = $canAccessLabourers || $canAccessLabourAttendance || $canAccessLabourPayroll;
            $canAccessUsers = $isSuperAdministrator || $sidebarUser?->can('admin.users.index');
            $canAccessAdminEmployees = $isSuperAdministrator || $sidebarUser?->can('admin.admin-employee.index');
            $canAccessNotifications = $isSuperAdministrator || $sidebarUser?->can('admin.notifications.index');
            $canAccessRoles = $isSuperAdministrator || $sidebarUser?->can('admin.roles.index');
            $canAccessLanguage = $isSuperAdministrator || $sidebarUser?->can('admin.language.index');
            $canAccessSettings = $isSuperAdministrator || $sidebarUser?->can('admin.general-setting.index');
            $canAccessActivityLogs = $isSuperAdministrator || $sidebarUser?->can('admin.activity-logs.index');
            $canAccessSystemLogs = $isSuperAdministrator || $sidebarUser?->can('admin.system-log.index');
            $canAccessProjectReports = $isSuperAdministrator || $sidebarUser?->can('admin.reports.project-site.index');
            $canAccessCostForecast = $isSuperAdministrator || $sidebarUser?->can('admin.reports.cost-forecast.index') || $sidebarUser?->can('admin.reports.project-site.index');
            $canAccessInventoryReports = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.index');
            $canAccessStockReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.stock.index');
            $canAccessMaterialCostReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.material-cost.index');
            $canAccessSiteMaterialCostReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.site-material-cost.index');
            $canAccessReceiptReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.receipts.index');
            $canAccessIssueReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.issues.index');
            $canAccessTransferReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.transfers.index');
            $canAccessConsumptionReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.consumption.index');
            $canAccessWastageReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.wastage.index');
            $canAccessAdjustmentReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.adjustments.index');
            $canAccessValuationReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.valuation.index');
            $canAccessMaterialLedgerReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.material-ledger.index');
            $canAccessMaterialMovementReport = $isSuperAdministrator || $sidebarUser?->can('admin.reports.inventory.material-movement.index');
            $canAccessAnyInventoryMaterialReport = $canAccessStockReport || $canAccessMaterialCostReport || $canAccessSiteMaterialCostReport || $canAccessReceiptReport || $canAccessIssueReport || $canAccessTransferReport || $canAccessConsumptionReport || $canAccessWastageReport || $canAccessAdjustmentReport || $canAccessValuationReport || $canAccessMaterialLedgerReport || $canAccessMaterialMovementReport;
            $canAccessEquipmentStatusReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.status.index');
            $canAccessEquipmentUtilizationReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.utilization.index');
            $canAccessEquipmentLocationReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.location.index');
            $canAccessEquipmentMovementReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.movement.index');
            $canAccessEquipmentCostReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.cost.index');
            $canAccessEquipmentDistributionReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.distribution.index');
            $canAccessEquipmentLifecycleReport = $isSuperAdministrator || $sidebarUser?->can('admin.equipment.reports.lifecycle.index');
            $canAccessAnyEquipmentReport = $canAccessEquipmentStatusReport || $canAccessEquipmentUtilizationReport || $canAccessEquipmentLocationReport || $canAccessEquipmentMovementReport || $canAccessEquipmentCostReport || $canAccessEquipmentDistributionReport || $canAccessEquipmentLifecycleReport;
            $canAccessMaintenanceSummaryReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.summary.index');
            $canAccessMaintenanceCostReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.cost.index');
            $canAccessMaintenanceServiceHistoryReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.service-history.index');
            $canAccessMaintenanceDowntimeReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.downtime.index');
            $canAccessMaintenanceUpcomingReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.upcoming.index');
            $canAccessMaintenanceSiteReport = $isSuperAdministrator || $sidebarUser?->can('admin.maintenance.reports.site.index');
            $canAccessAnyMaintenanceReport = $canAccessMaintenanceSummaryReport || $canAccessMaintenanceCostReport || $canAccessMaintenanceServiceHistoryReport || $canAccessMaintenanceDowntimeReport || $canAccessMaintenanceUpcomingReport || $canAccessMaintenanceSiteReport;
        @endphp

        <x-sidebar.group :title="__('Workspace')">
            <x-sidebar.link :href="route('admin.dashboard.index')" :title="__('Dashboard')" icon="admin/assets/img/icons/dashboard.svg"
                :active="request()->routeIs('admin.dashboard.index*')" />

            @if ($canAccessNotifications)
                <x-sidebar.link :href="route('admin.notifications.index')" :title="__('Notifications')" icon="admin/assets/img/icons/notification.svg"
                    :active="request()->routeIs('admin.notifications.*') || request()->routeIs('admin.notification-preferences.*')" />
            @endif
        </x-sidebar.group>

        {{-- PROJECT MANAGEMENT --}}
        @if ($canAccessProjects || $canAccessSites || $canAccessSiteAssignments || $canAccessSiteOverview || $canAccessProgress || $canAccessMediaLibrary)
        <x-sidebar.group :title="__('PROJECT MANAGEMENT')">
            @if ($canAccessProjects || $canAccessSites || $canAccessSiteAssignments || $canAccessSiteOverview)
                <x-sidebar.dropdown href="{{ route('admin.projects.index') }}" :title="__('Projects & Sites')" icon="admin/assets/img/icons/building_construction.svg"
                    :active="request()->routeIs('admin.projects.*') || request()->routeIs('admin.sites.*')">
                    @if ($canAccessProjects)
                        <x-sidebar.sublink href="{{ route('admin.projects.index') }}" :title="__('Projects')"
                            :active="request()->routeIs('admin.projects.*')" />
                    @endif
                    @if ($canAccessSites)
                        <x-sidebar.sublink href="{{ route('admin.sites.index') }}" :title="__('Sites')"
                            :active="request()->routeIs('admin.sites.index') && request('archived', 'no') !== 'yes'" />
                        <x-sidebar.sublink href="{{ route('admin.sites.index', ['archived' => 'yes']) }}" :title="__('Archived Sites')"
                            :active="request()->routeIs('admin.sites.index') && request('archived') === 'yes'" />
                    @endif
                    @if ($canAccessSiteAssignments)
                        <x-sidebar.sublink href="{{ route('admin.sites.assignments') }}" :title="__('Site Assignments')"
                            :active="request()->routeIs('admin.sites.assignments')" />
                    @endif
                    @if ($canAccessSiteOverview)
                        <x-sidebar.sublink href="{{ route('admin.sites.overview') }}" :title="__('Site Overview')"
                            :active="request()->routeIs('admin.sites.overview')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessProgress)
                <x-sidebar.dropdown href="{{ route('admin.progress-reports.index') }}" :title="__('Progress Management')" icon="admin/assets/img/icons/progress.svg"
                    :active="request()->routeIs('admin.progress-reports.*')">
                    <x-sidebar.sublink href="{{ route('admin.progress-reports.index') }}" :title="__('Progress Reports')"
                        :active="request()->routeIs('admin.progress-reports.*')" />
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessMediaLibrary)
                <x-sidebar.dropdown href="{{ route('admin.media-library.index') }}" :title="__('Media Library')" icon="admin/assets/img/icons/media_image.svg"
                    :active="request()->routeIs('admin.media-library.*')">
                    <x-sidebar.sublink href="{{ route('admin.media-library.index') }}" :title="__('All Files')"
                        :active="request()->routeIs('admin.media-library.index')" />
                    <x-sidebar.sublink href="{{ route('admin.media-library.folder') }}" :title="__('Folders')"
                        :active="request()->routeIs('admin.media-library.folder')" />
                    <x-sidebar.sublink href="{{ route('admin.media-library.category') }}" :title="__('Categories')"
                        :active="request()->routeIs('admin.media-library.category')" />
                </x-sidebar.dropdown>
            @endif
        </x-sidebar.group>
        @endif

        {{-- DOCUMENTS --}}
        {{-- @if ($canAccessDocuments || $canAccessDocumentFolders || $canAccessDocumentCategories)
        <x-sidebar.group :title="__('DOCUMENTS')">
            @if ($canAccessDocuments)
                <x-sidebar.dropdown href="{{ route('admin.documents.index') }}" :title="__('Documents')" icon="admin/assets/img/icons/document.svg"
                    :active="request()->routeIs('admin.documents.*') && !request()->routeIs('admin.documents.categories.*') && !request()->routeIs('admin.documents.folders.*')">
                    <x-sidebar.sublink href="{{ route('admin.documents.index') }}" :title="__('All Documents')"
                        :active="request()->routeIs('admin.documents.index')" />
                    @can('admin.documents.store')
                        <x-sidebar.sublink href="{{ route('admin.documents.create') }}" :title="__('Create Document')"
                            :active="request()->routeIs('admin.documents.create')" />
                    @endcan
                </x-sidebar.dropdown>
            @endif
            @if ($canAccessDocumentFolders)
                <x-sidebar.link :href="route('admin.documents.folders.index')" :title="__('Document Folders')" icon="admin/assets/img/icons/box.svg"
                    :active="request()->routeIs('admin.documents.folders.*')" />
            @endif
            @if ($canAccessDocumentCategories)
                <x-sidebar.link :href="route('admin.documents.categories.index')" :title="__('Document Categories')" icon="admin/assets/img/icons/objects-column.svg"
                    :active="request()->routeIs('admin.documents.categories.*')" />
            @endif
        </x-sidebar.group>
        @endif --}}

        {{-- MATERIAL MANAGEMENT --}}
        @if (
            $canAccessInventoryCategories ||
                $canAccessInventoryUnits ||
                $canAccessInventoryMaterials ||
                $canAccessInventorySuppliers ||
                $canAccessInventoryStocks ||
                $canAccessInventoryTransactions ||
                $canAccessStockAlerts ||
                $canAccessStockAdjustments ||
                $canAccessPurchaseReorders ||
                $canAccessPurchaseReceipts ||
                $canAccessPurchaseReturns ||
                $canAccessMaterialIssuance ||
                $canAccessMaterialTransfers)
        <x-sidebar.group :title="__('MATERIAL MANAGEMENT')">
            @if (
                $canAccessInventoryCategories ||
                    $canAccessInventoryUnits ||
                    $canAccessInventoryMaterials ||
                    $canAccessInventorySuppliers ||
                    $canAccessInventoryStocks ||
                    $canAccessInventoryTransactions ||
                    $canAccessStockAlerts ||
                    $canAccessStockAdjustments)
                <x-sidebar.dropdown href="{{ route('admin.inventory.stocks.index') }}" :title="__('Inventory')" icon="admin/assets/img/icons/inventory.svg"
                    :active="request()->routeIs('admin.inventory.*') || request()->routeIs('admin.stock-alerts.*') || request()->routeIs('admin.stock-adjustments.*')">
                    @if ($canAccessInventoryMaterials)
                        <x-sidebar.sublink href="{{ route('admin.inventory.materials.index') }}" :title="__('Materials')"
                            :active="request()->routeIs('admin.inventory.materials.*')" />
                    @endif
                    @if ($canAccessInventoryCategories)
                        <x-sidebar.sublink href="{{ route('admin.inventory.categories.index') }}" :title="__('Categories')"
                            :active="request()->routeIs('admin.inventory.categories.*')" />
                    @endif
                    @if ($canAccessInventoryUnits)
                        <x-sidebar.sublink href="{{ route('admin.inventory.units.index') }}" :title="__('Units')"
                            :active="request()->routeIs('admin.inventory.units.*')" />
                    @endif
                    @if ($canAccessInventorySuppliers)
                        <x-sidebar.sublink href="{{ route('admin.inventory.suppliers.index') }}" :title="__('Suppliers')"
                            :active="request()->routeIs('admin.inventory.suppliers.*')" />
                    @endif
                    @if ($canAccessInventoryStocks)
                        <x-sidebar.sublink href="{{ route('admin.inventory.stocks.index') }}" :title="__('Stock Overview')"
                            :active="request()->routeIs('admin.inventory.stocks.index')" />
                    @endif
                    @if ($canAccessInventoryTransactions)
                        <x-sidebar.sublink href="{{ route('admin.inventory.transactions.index') }}" :title="__('Inventory Ledger')"
                            :active="request()->routeIs('admin.inventory.transactions.*')" />
                    @endif
                    @if ($canAccessStockAlerts)
                        <x-sidebar.sublink href="{{ route('admin.stock-alerts.index') }}" :title="__('Stock Alerts')"
                            :active="request()->routeIs('admin.stock-alerts.*')" />
                    @endif
                    @if ($canAccessStockAdjustments)
                        <x-sidebar.sublink href="{{ route('admin.stock-adjustments.index') }}" :title="__('Adjustments')"
                            :active="request()->routeIs('admin.stock-adjustments.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessPurchaseReorders || $canAccessPurchaseReceipts || $canAccessPurchaseReturns)
                <x-sidebar.dropdown href="{{ route('admin.purchasing.reorders.index') }}" :title="__('Purchasing')" icon="admin/assets/img/icons/purchase.svg"
                    :active="request()->routeIs('admin.purchasing.*')">
                    @if ($canAccessPurchaseReorders)
                        <x-sidebar.sublink href="{{ route('admin.purchasing.reorders.index') }}" :title="__('Purchase Requests')"
                            :active="request()->routeIs('admin.purchasing.reorders.*')" />
                    @endif
                    @if ($canAccessPurchaseReceipts)
                        <x-sidebar.sublink href="{{ route('admin.purchasing.receipts.index') }}" :title="__('Goods Receipts')"
                            :active="request()->routeIs('admin.purchasing.receipts.*')" />
                    @endif
                    @if ($canAccessPurchaseReturns)
                        <x-sidebar.sublink href="{{ route('admin.purchasing.returns.index') }}" :title="__('Purchase Returns')"
                            :active="request()->routeIs('admin.purchasing.returns.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessMaterialTransfers)
                <x-sidebar.dropdown href="{{ route('admin.material-transfers.index') }}" :title="__('Material Transfers')" icon="admin/assets/img/icons/material_transfer.svg"
                    :active="request()->routeIs('admin.material-transfers.*')">
                    <x-sidebar.sublink href="{{ route('admin.material-transfers.index') }}" :title="__('Transfer Requests')"
                        :active="request()->routeIs('admin.material-transfers.*')" />
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessMaterialIssuance)
                <x-sidebar.dropdown href="{{ route('admin.material-issuances.index') }}" :title="__('Material Issuance')" icon="admin/assets/img/icons/material_issue.svg"
                    :active="request()->routeIs('admin.material-issuances.*')">
                    <x-sidebar.sublink href="{{ route('admin.material-issuances.index') }}" :title="__('Issue Requests')"
                        :active="request()->routeIs('admin.material-issuances.*')" />
                </x-sidebar.dropdown>
            @endif
        </x-sidebar.group>
        @endif

        {{-- WORKFORCE & SUBCONTRACTORS --}}
        @if ($canAccessSubcontractors || $canAccessLabour)
        <x-sidebar.group :title="__('WORKFORCE')">
            @if ($canAccessSubcontractors)
                <x-sidebar.dropdown href="{{ route('admin.subcontractors.subcontractors.index') }}" :title="__('Subcontractors')" icon="admin/assets/img/icons/subconstruction.svg"
                    :active="request()->routeIs('admin.subcontractors.*')">
                    @if ($canAccessSubcontractorMaster)
                        <x-sidebar.sublink href="{{ route('admin.subcontractors.subcontractors.index') }}" :title="__('Subcontractors')"
                            :active="request()->routeIs('admin.subcontractors.subcontractors.*')" />
                    @endif
                    @if ($canAccessSubcontractorContracts)
                        <x-sidebar.sublink href="{{ route('admin.subcontractors.contracts.index') }}" :title="__('Contracts')"
                            :active="request()->routeIs('admin.subcontractors.contracts.*')" />
                    @endif
                    @if ($canAccessSubcontractorCertificates)
                        <x-sidebar.sublink href="{{ route('admin.subcontractors.certificates.index') }}" :title="__('Payment Certificates')"
                            :active="request()->routeIs('admin.subcontractors.certificates.*')" />
                    @endif
                    @if ($canAccessSubcontractorStatements)
                        <x-sidebar.sublink href="{{ route('admin.subcontractors.statements.index') }}" :title="__('Statements')"
                            :active="request()->routeIs('admin.subcontractors.statements.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif
            @if ($canAccessLabour)
                <x-sidebar.dropdown href="{{ route('admin.labour.labourers.index') }}" :title="__('Casual Labour')" icon="admin/assets/img/icons/labour.svg"
                    :active="request()->routeIs('admin.labour.*')">
                    @if ($canAccessLabourers)
                        <x-sidebar.sublink href="{{ route('admin.labour.labourers.index') }}" :title="__('Labourers')"
                            :active="request()->routeIs('admin.labour.labourers.*')" />
                    @endif
                    @if ($canAccessLabourAttendance)
                        <x-sidebar.sublink href="{{ route('admin.labour.attendances.index') }}" :title="__('Attendance')"
                            :active="request()->routeIs('admin.labour.attendances.*')" />
                    @endif
                    @if ($canAccessLabourPayroll)
                        <x-sidebar.sublink href="{{ route('admin.labour.payrolls.index') }}" :title="__('Weekly Payroll')"
                            :active="request()->routeIs('admin.labour.payrolls.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif
        </x-sidebar.group>
        @endif

        {{-- RESOURCE MANAGEMENT --}}
        @if (
            $isSuperAdministrator ||
                $sidebarUser?->can('admin.equipment.categories.index') ||
                $sidebarUser?->can('admin.equipment.assets.index') ||
                $canAccessEquipmentAssignments ||
                $canAccessEquipmentMovements ||
                $sidebarUser?->can('admin.equipment.meter-readings.index') ||
                $sidebarUser?->can('admin.equipment.status-history.index') ||
                $canAccessEquipmentMaintenancePlans ||
                $canAccessEquipmentMaintenance)
        <x-sidebar.group :title="__('RESOURCE MANAGEMENT')">
            @if (
                $isSuperAdministrator ||
                    $sidebarUser?->can('admin.equipment.categories.index') ||
                    $sidebarUser?->can('admin.equipment.assets.index') ||
                    $canAccessEquipmentAssignments ||
                    $canAccessEquipmentMovements ||
                    $sidebarUser?->can('admin.equipment.meter-readings.index') ||
                    $sidebarUser?->can('admin.equipment.status-history.index'))
                <x-sidebar.dropdown href="#" :title="__('Equipment')" icon="admin/assets/img/icons/equipment.svg"
                    :active="request()->routeIs('admin.equipment.*') && ! request()->routeIs('admin.equipment.reports.*')">
                    @if ($canAccessEquipmentAssets)
                        <x-sidebar.sublink href="{{ route('admin.equipment.assets.index') }}" :title="__('Equipment Register')"
                            :active="request()->routeIs('admin.equipment.assets.index') || request()->routeIs('admin.equipment.assets.create') || request()->routeIs('admin.equipment.assets.show') || request()->routeIs('admin.equipment.assets.edit')" />
                    @endif
                    @if ($canAccessEquipmentAssignments)
                        <x-sidebar.sublink href="{{ route('admin.equipment.assignments.index') }}" :title="__('Site Assignments')"
                            :active="request()->routeIs('admin.equipment.assignments.*') || request()->routeIs('admin.equipment.assets.assignments.*')" />
                    @endif
                    @if ($canAccessEquipmentMovements)
                        <x-sidebar.sublink href="{{ route('admin.equipment.movements.index', ['record_view' => 'arrival']) }}" :title="__('Arrival Records')"
                            :active="request()->routeIs('admin.equipment.movements.*') && request('record_view') === 'arrival'" />
                        <x-sidebar.sublink href="{{ route('admin.equipment.movements.index', ['record_view' => 'dispatch']) }}" :title="__('Dispatch Records')"
                            :active="request()->routeIs('admin.equipment.movements.*') && request('record_view') === 'dispatch'" />
                        <x-sidebar.sublink href="{{ route('admin.equipment.movements.index') }}" :title="__('Movements')"
                            :active="request()->routeIs('admin.equipment.movements.*') && ! request()->filled('record_view')" />
                    @endif
                    @if ($isSuperAdministrator || $sidebarUser?->can('admin.equipment.meter-readings.index'))
                        <x-sidebar.sublink href="{{ route('admin.equipment.meter-readings.index') }}" :title="__('Meter Readings')"
                            :active="request()->routeIs('admin.equipment.meter-readings.*')" />
                    @endif
                    @if ($isSuperAdministrator || $sidebarUser?->can('admin.equipment.status-history.index'))
                        <x-sidebar.sublink href="{{ route('admin.equipment.status-history.index') }}" :title="__('Status History')"
                            :active="request()->routeIs('admin.equipment.status-history.*')" />
                    @endif
                    @if ($isSuperAdministrator || $sidebarUser?->can('admin.equipment.categories.index'))
                        <x-sidebar.sublink href="{{ route('admin.equipment.categories.index') }}" :title="__('Equipment Categories')"
                            :active="request()->routeIs('admin.equipment.categories.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessEquipmentMaintenancePlans || $canAccessEquipmentMaintenance)
                <x-sidebar.dropdown href="{{ $canAccessEquipmentMaintenancePlans
                    ? route('admin.equipment.maintenance-plans.index')
                    : route('admin.equipment.maintenance.index') }}" :title="__('Maintenance')" icon="admin/assets/img/icons/maintenance.svg"
                    :active="request()->routeIs('admin.equipment.maintenance-plans.*') || request()->routeIs('admin.equipment.maintenance.*')">
                    @if ($canAccessEquipmentMaintenancePlans)
                        <x-sidebar.sublink href="{{ route('admin.equipment.maintenance-plans.index') }}" :title="__('Maintenance Plans')"
                            :active="request()->routeIs('admin.equipment.maintenance-plans.*')" />
                    @endif
                    @if ($canAccessEquipmentMaintenance)
                        <x-sidebar.sublink href="{{ route('admin.equipment.maintenance.index') }}" :title="__('Maintenance Records')"
                            :active="request()->routeIs('admin.equipment.maintenance.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif
        </x-sidebar.group>
        @endif

        {{-- WORKFLOW --}}
        @if (
            $canAccessDepartments ||
                $canAccessDesignations ||
                $canAccessEmployees ||
                $canAccessAttendanceShifts ||
                $canAccessAttendanceRecords ||
                $canAccessOccupancyAllocations ||
                $canAccessOccupants ||
                $canAccessApprovalInbox ||
                $canAccessApprovalRequests ||
                $canAccessApprovalWorkflows)
        <x-sidebar.group :title="__('WORKFLOW')">
            @if (
                $canAccessDepartments ||
                    $canAccessDesignations ||
                    $canAccessEmployees ||
                    $canAccessAttendanceShifts ||
                    $canAccessAttendanceRecords)
                <x-sidebar.dropdown href="{{ route('admin.employees.index') }}" :title="__('HR & Attendance')" icon="admin/assets/img/icons/hr_admin.svg"
                    :active="request()->routeIs('admin.departments.*') || request()->routeIs('admin.designations.*') || request()->routeIs('admin.employees.*') || request()->routeIs('admin.attendance.shifts.*') || request()->routeIs('admin.attendance.records.*')">
                    @if ($canAccessEmployees)
                        <x-sidebar.sublink href="{{ route('admin.employees.index') }}" :title="__('Employees')" :active="request()->routeIs('admin.employees.*')" />
                    @endif
                    @if ($canAccessDepartments)
                        <x-sidebar.sublink href="{{ route('admin.departments.index') }}" :title="__('Departments')" :active="request()->routeIs('admin.departments.*')" />
                    @endif
                    @if ($canAccessDesignations)
                        <x-sidebar.sublink href="{{ route('admin.designations.index') }}" :title="__('Designations')" :active="request()->routeIs('admin.designations.*')" />
                    @endif
                    @if ($canAccessAttendanceShifts)
                        <x-sidebar.sublink href="{{ route('admin.attendance.shifts.index') }}" :title="__('Attendance Shifts')" :active="request()->routeIs('admin.attendance.shifts.*')" />
                    @endif
                    @if ($canAccessAttendanceRecords)
                        <x-sidebar.sublink href="{{ route('admin.attendance.records.index') }}" :title="__('Attendance Records')" :active="request()->routeIs('admin.attendance.records.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessOccupancyAllocations || $canAccessOccupants)
                <x-sidebar.dropdown href="{{ $canAccessOccupants ? route('admin.occupancy.occupants.index') : route('admin.occupancy.allocations.index') }}" :title="__('Occupancy')" icon="admin/assets/img/icons/door.svg"
                    :active="request()->routeIs('admin.occupancy.allocations.*') || request()->routeIs('admin.occupancy.occupants.*')">
                    @if ($canAccessOccupancyAllocations)
                        <x-sidebar.sublink href="{{ route('admin.occupancy.allocations.index') }}" :title="__('Allocation List')" :active="request()->routeIs('admin.occupancy.allocations.*')" />
                    @endif
                    @if ($canAccessOccupants)
                        <x-sidebar.sublink href="{{ route('admin.occupancy.occupants.index') }}" :title="__('Occupants')" :active="request()->routeIs('admin.occupancy.occupants.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif

            @if ($canAccessApprovalInbox || $canAccessApprovalRequests || $canAccessApprovalWorkflows)
                <x-sidebar.dropdown href="{{ route('admin.approvals.inbox.index') }}" :title="__('Approvals')" icon="admin/assets/img/icons/user_approval.svg"
                    :active="request()->routeIs('admin.approvals.*')">
                    @if ($canAccessApprovalInbox)
                        <x-sidebar.sublink href="{{ route('admin.approvals.inbox.index') }}" :title="__('Approval Inbox')"
                            :active="request()->routeIs('admin.approvals.inbox.*')" />
                    @endif
                    @if ($canAccessApprovalRequests)
                        <x-sidebar.sublink href="{{ route('admin.approvals.requests.index') }}" :title="__('Approval Requests')"
                            :active="request()->routeIs('admin.approvals.requests.*')" />
                    @endif
                    @if ($canAccessApprovalWorkflows)
                        <x-sidebar.sublink href="{{ route('admin.approvals.workflows.index') }}" :title="__('Approval Workflows')"
                            :active="request()->routeIs('admin.approvals.workflows.*')" />
                    @endif
                </x-sidebar.dropdown>
            @endif
        </x-sidebar.group>
        @endif

        @if ($canAccessUsers || $canAccessAdminEmployees || $canAccessRoles || $canAccessLanguage || $canAccessSettings || $canAccessActivityLogs || $canAccessSystemLogs)
            <x-sidebar.group :title="__('Administration')">
                @if ($canAccessUsers || $canAccessAdminEmployees)
                    <x-sidebar.dropdown href="{{ $canAccessUsers ? route('admin.users.index') : route('admin.roles.index') }}" :title="__('People & Access')" icon="admin/assets/img/icons/user_list.svg"
                        :active="request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*')">
                        @if ($canAccessUsers)
                            <x-sidebar.sublink href="{{ route('admin.users.index') }}" :title="__('Users')" :active="request()->routeIs('admin.users.*')" />
                        @endif
                        @if ($canAccessRoles)
                            <x-sidebar.sublink href="{{ route('admin.roles.index') }}" :title="__('Roles & Permissions')" :active="request()->routeIs('admin.roles.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif

                @if ($canAccessSettings || $canAccessLanguage)
                    <x-sidebar.dropdown href="{{ route('admin.general-setting.index') }}" :title="__('System Settings')" icon="admin/assets/img/icons/setting.svg"
                        :active="request()->is('general-setting*') ||
                            request()->is('company-profile*') ||
                            request()->routeIs('admin.language.*') ||
                            request()->routeIs('admin.settings.*') ||
                            request()->routeIs('admin.mail.*') ||
                            request()->routeIs('admin.pusher.*') ||
                            request()->routeIs('admin.firebase.*') ||
                            request()->routeIs('admin.twilio.*') ||
                            request()->routeIs('admin.google-maps.*') ||
                            request()->routeIs('admin.payment-gateway.*')">
                        @if ($canAccessSettings)
                            <x-sidebar.sublink href="{{ route('admin.general-setting.index') }}" :title="__('General Settings')"
                                :active="request()->is('general-setting*') || request()->is('company-profile*')" />
                        @endif
                        @if ($canAccessLanguage)
                            <x-sidebar.sublink href="{{ route('admin.language.index') }}" :title="__('Languages')" :active="request()->routeIs('admin.language.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif

                @if ($canAccessActivityLogs || $canAccessSystemLogs)
                    <x-sidebar.dropdown href="{{ $canAccessActivityLogs ? route('admin.activity-logs.index') : route('admin.system-log.index') }}" :title="__('Security & Logs')" icon="admin/assets/img/icons/security_log.svg"
                        :active="request()->routeIs('admin.activity-logs.*') || request()->routeIs('admin.system-log.*')">
                        @if ($canAccessActivityLogs)
                            <x-sidebar.sublink href="{{ route('admin.activity-logs.index') }}" :title="__('Activity Logs')" :active="request()->routeIs('admin.activity-logs.*')" />
                        @endif
                        @if ($canAccessSystemLogs)
                            <x-sidebar.sublink href="{{ route('admin.system-log.index') }}" :title="__('System Logs')" :active="request()->routeIs('admin.system-log.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif
            </x-sidebar.group>
        @endif

        @if (
            $canAccessProjectReports ||
                $canAccessCostForecast ||
                $canAccessInventoryReports ||
                $canAccessAttendanceReports ||
                $canAccessOccupancyReports ||
                $canAccessAnyEquipmentReport ||
                $canAccessAnyMaintenanceReport)
            <x-sidebar.group :title="__('Reporting')">
                @if ($canAccessProjectReports)
                    <x-sidebar.dropdown href="{{ route('admin.reports.project-site.index') }}" :title="__('Site & Project Reports')" icon="admin/assets/img/icons/building.svg"
                        :active="request()->routeIs('admin.reports.project-site.*')">
                        <x-sidebar.sublink href="{{ route('admin.reports.project-site.index', ['report' => 'dashboard_overview']) }}" :title="__('Dashboard Overview')"
                            :active="request()->routeIs('admin.reports.project-site.*') && request('report', 'dashboard_overview') === 'dashboard_overview'" />
                        <x-sidebar.sublink href="{{ route('admin.reports.project-site.index', ['report' => 'project_breakdown']) }}" :title="__('Project Breakdown')"
                            :active="request()->routeIs('admin.reports.project-site.*') && request('report') === 'project_breakdown'" />
                        <x-sidebar.sublink href="{{ route('admin.reports.project-site.index', ['report' => 'site_breakdown']) }}" :title="__('Site Breakdown')"
                            :active="request()->routeIs('admin.reports.project-site.*') && request('report') === 'site_breakdown'" />
                        <x-sidebar.sublink href="{{ route('admin.reports.project-site.index', ['report' => 'cost_summary']) }}" :title="__('Cost Summary')"
                            :active="request()->routeIs('admin.reports.project-site.*') && request('report') === 'cost_summary'" />
                        <x-sidebar.sublink href="{{ route('admin.reports.project-site.index', ['report' => 'delayed_sites']) }}" :title="__('Delayed Sites')"
                            :active="request()->routeIs('admin.reports.project-site.*') && request('report') === 'delayed_sites'" />
                    </x-sidebar.dropdown>
                @endif
                @if ($canAccessCostForecast)
                    <x-sidebar.link :href="route('admin.reports.cost-forecast.index')" :title="__('Cost Overrun Prediction')" icon="admin/assets/img/icons/bullseye-arrow.svg"
                        :active="request()->routeIs('admin.reports.cost-forecast.*')" />
                @endif
                @if ($canAccessInventoryReports || $canAccessAnyInventoryMaterialReport)
                    <x-sidebar.dropdown href="{{ route('admin.reports.inventory.index') }}" :title="__('Inventory Reports')" icon="admin/assets/img/icons/inventory_report.svg"
                        :active="request()->routeIs('admin.reports.inventory.*')">
                        @if ($canAccessInventoryReports)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.index') }}" :title="__('Overview')"
                                :active="request()->routeIs('admin.reports.inventory.index')" />
                        @endif
                        @if ($canAccessStockReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.stock.index') }}" :title="__('Stock Report')"
                                :active="request()->routeIs('admin.reports.inventory.stock.*')" />
                        @endif
                        @if ($canAccessMaterialCostReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.material-cost.index') }}" :title="__('Material Cost Report')"
                                :active="request()->routeIs('admin.reports.inventory.material-cost.*')" />
                        @endif
                        @if ($canAccessSiteMaterialCostReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.site-material-cost.index') }}" :title="__('Site Material Cost Report')"
                                :active="request()->routeIs('admin.reports.inventory.site-material-cost.*')" />
                        @endif
                        @if ($canAccessReceiptReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.receipts.index') }}" :title="__('Receipt Report')"
                                :active="request()->routeIs('admin.reports.inventory.receipts.*')" />
                        @endif
                        @if ($canAccessIssueReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.issues.index') }}" :title="__('Issue Report')"
                                :active="request()->routeIs('admin.reports.inventory.issues.*')" />
                        @endif
                        @if ($canAccessTransferReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.transfers.index') }}" :title="__('Transfer Report')"
                                :active="request()->routeIs('admin.reports.inventory.transfers.*')" />
                        @endif
                        @if ($canAccessConsumptionReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.consumption.index') }}" :title="__('Consumption Report')"
                                :active="request()->routeIs('admin.reports.inventory.consumption.*')" />
                        @endif
                        @if ($canAccessWastageReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.wastage.index') }}" :title="__('Wastage Report')"
                                :active="request()->routeIs('admin.reports.inventory.wastage.*')" />
                        @endif
                        @if ($canAccessAdjustmentReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.adjustments.index') }}" :title="__('Adjustment Report')"
                                :active="request()->routeIs('admin.reports.inventory.adjustments.*')" />
                        @endif
                        @if ($canAccessValuationReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.valuation.index') }}" :title="__('Valuation Report')"
                                :active="request()->routeIs('admin.reports.inventory.valuation.*')" />
                        @endif
                        @if ($canAccessMaterialLedgerReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.material-ledger.index') }}" :title="__('Material Ledger Report')"
                                :active="request()->routeIs('admin.reports.inventory.material-ledger.*')" />
                        @endif
                        @if ($canAccessMaterialMovementReport)
                            <x-sidebar.sublink href="{{ route('admin.reports.inventory.material-movement.index') }}" :title="__('Material Movement Report')"
                                :active="request()->routeIs('admin.reports.inventory.material-movement.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif
                @if ($canAccessAttendanceReports)
                    <x-sidebar.link :href="route('admin.attendance.reports.index')" :title="__('Attendance Reports')" icon="admin/assets/img/icons/attendence.svg"
                        :active="request()->routeIs('admin.attendance.reports.*')" />
                @endif
                @if ($canAccessAnyEquipmentReport)
                    <x-sidebar.dropdown href="{{ route('admin.equipment.reports.status.index') }}" :title="__('Equipment Reports')" icon="admin/assets/img/icons/equipment_report.svg"
                        :active="request()->routeIs('admin.equipment.reports.*')">
                        @if ($canAccessEquipmentStatusReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.status.index') }}" :title="__('Status Report')"
                                :active="request()->routeIs('admin.equipment.reports.status.*')" />
                        @endif
                        @if ($canAccessEquipmentUtilizationReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.utilization.index') }}" :title="__('Utilization Report')"
                                :active="request()->routeIs('admin.equipment.reports.utilization.*')" />
                        @endif
                        @if ($canAccessEquipmentLocationReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.location.index') }}" :title="__('Location Report')"
                                :active="request()->routeIs('admin.equipment.reports.location.*')" />
                        @endif
                        @if ($canAccessEquipmentMovementReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.movement.index') }}" :title="__('Movement Report')"
                                :active="request()->routeIs('admin.equipment.reports.movement.*')" />
                        @endif
                        @if ($canAccessEquipmentCostReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.cost.index') }}" :title="__('Cost Report')"
                                :active="request()->routeIs('admin.equipment.reports.cost.*')" />
                        @endif
                        @if ($canAccessEquipmentDistributionReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.distribution.index') }}" :title="__('Site Distribution Report')"
                                :active="request()->routeIs('admin.equipment.reports.distribution.*')" />
                        @endif
                        @if ($canAccessEquipmentLifecycleReport)
                            <x-sidebar.sublink href="{{ route('admin.equipment.reports.lifecycle.index') }}" :title="__('Lifecycle Report')"
                                :active="request()->routeIs('admin.equipment.reports.lifecycle.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif
                @if ($canAccessAnyMaintenanceReport)
                    <x-sidebar.dropdown href="{{ route('admin.maintenance.reports.summary.index') }}" :title="__('Maintenance Reports')" icon="admin/assets/img/icons/maintenance.svg"
                        :active="request()->routeIs('admin.maintenance.reports.*')">
                        @if ($canAccessMaintenanceSummaryReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.summary.index') }}" :title="__('Maintenance Summary')"
                                :active="request()->routeIs('admin.maintenance.reports.summary.*')" />
                        @endif
                        @if ($canAccessMaintenanceCostReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.cost.index') }}" :title="__('Maintenance Cost Report')"
                                :active="request()->routeIs('admin.maintenance.reports.cost.*')" />
                        @endif
                        @if ($canAccessMaintenanceServiceHistoryReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.service-history.index') }}" :title="__('Service History')"
                                :active="request()->routeIs('admin.maintenance.reports.service-history.*')" />
                        @endif
                        @if ($canAccessMaintenanceDowntimeReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.downtime.index') }}" :title="__('Downtime Report')"
                                :active="request()->routeIs('admin.maintenance.reports.downtime.*')" />
                        @endif
                        @if ($canAccessMaintenanceUpcomingReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.upcoming.index') }}" :title="__('Upcoming Maintenance')"
                                :active="request()->routeIs('admin.maintenance.reports.upcoming.*')" />
                        @endif
                        @if ($canAccessMaintenanceSiteReport)
                            <x-sidebar.sublink href="{{ route('admin.maintenance.reports.site.index') }}" :title="__('Site Maintenance Report')"
                                :active="request()->routeIs('admin.maintenance.reports.site.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif
                @if ($canAccessOccupancyReports)
                    <x-sidebar.dropdown href="{{ route('admin.occupancy.reports.site-breakdown.index') }}" :title="__('Occupancy Reports')" icon="admin/assets/img/icons/occupancy_report.svg"
                        :active="request()->routeIs('admin.occupancy.reports.*')">
                        @if ($canAccessOccupancySiteBreakdownReport)
                            <x-sidebar.sublink href="{{ route('admin.occupancy.reports.site-breakdown.index') }}" :title="__('Site Breakdown')"
                                :active="request()->routeIs('admin.occupancy.reports.site-breakdown.*')" />
                        @endif
                        @if ($canAccessOccupancyAllocationHistoryReport)
                            <x-sidebar.sublink href="{{ route('admin.occupancy.reports.allocation-history.index') }}" :title="__('Allocation History')"
                                :active="request()->routeIs('admin.occupancy.reports.allocation-history.*')" />
                        @endif
                    </x-sidebar.dropdown>
                @endif
            </x-sidebar.group>
        @endif

        <!-- Sign Out -->
        <div class="sidebar-author flex items-center gap-3 py-3 px-1 border-t border-[#E2E6EA] mt-auto">
            <div class="author-left-content flex gap-3 items-center min-w-0">
                <a href="#" class="flex-shrink-0">
                    <img class="sidebar-author-img w-9 h-9 rounded-full object-cover border border-[#E2E6EA]"
                        src="{{ asset('admin/assets/img/author/author-01.png') }}" alt="">
                </a>
                <div class="sidebar-info min-w-0">
                    <h5 class="text-sm font-semibold text-[#0F172A] truncate leading-tight">{{ auth()->user()?->name }}</h5>
                    <span class="text-xs font-normal text-[#8D9BAD] truncate block leading-tight">{{ auth()->user()?->email }}</span>
                    @if (auth()->user()?->roleName())
                        <span class="block text-[11px] font-medium text-[#FF6A00] leading-tight mt-0.5">{{ auth()->user()->roleName() }}</span>
                    @endif
                </div>
            </div>
            <div class="icon ml-auto flex-shrink-0">
                <a href="javascript:void(0)" onclick="document.getElementById('logout-form').submit();" class="w-8 h-8 rounded-md flex items-center justify-center text-[#8D9BAD] hover:text-[#DC2626] hover:bg-[#FEE2E2] transition-colors" title="{{ __('Logout') }}">
                    <img src="{{ asset('admin/assets/img/icons/exit.svg') }}" alt="{{ __('Logout') }}" class="w-4 h-4">
                </a>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('admin.auth.logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</section>


<style>
    @media (min-width: 992px) {

        body.sidebar-collapsed .rs-sidebar-wrapper:hover {
            width: 307px;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .sidebar-list > li > a {
            gap: 10px;
            width: 100%;
            justify-content: flex-start;
            padding: 0 10px;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .sidebar-list li a span {
            color: #334155;
            display: block;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .sidebar-list li a.active span {
            color: #EA580C;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .sidebar-list li a .dropdown-chevron {
            display: block !important;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .main-content > .item > h4 {
            opacity: 1;
            height: auto;
            display: block;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .submenu.open {
            grid-template-rows: 1fr;
        }

        body.sidebar-collapsed .rs-sidebar-wrapper:hover .sidebar-author .author-left-content {
            display: flex;
        }
    }
</style>
