<x-app-layout>
    <x-slot name="title">Staff</x-slot>



    <div class="min-h-screen bg-white text-gray-900" x-data="staffTable()">

        <div class="min-h-screen lg:flex">
  
            <x-admin-sidebar />


            <main class="min-w-0 flex-1 flex-col gap-6 p-4 sm:p-6 lg:p-8">

                {{-- Header --}}
                <div class="mb-6 flex items-start justify-between gap-4">

                    <div>
                        <h1 class="text-2xl font-medium">
                            Staff
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Manage staff accounts and roles
                        </p>
                    </div>

                    <a href="{{ route('admin.users.create') }}"
                        class="inline-flex shrink-0 items-center gap-2
                               rounded-lg bg-gray-900 px-4 py-2.5
                               text-sm font-medium text-white
                               transition hover:bg-gray-800">
                        <i class="ti ti-user-plus"></i>
                        Add staff
                    </a>

                </div>


                {{-- =================================================
                     SEARCH + FILTER
                     ================================================= --}}
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center">

                    {{-- Search --}}
                    <div class="relative w-full sm:max-w-md">

                        <i
                            class="ti ti-search absolute left-3 top-1/2
                                   -translate-y-1/2 text-gray-400"></i>

                        <input type="text" x-model="search" placeholder="Search staff..."
                            class="w-full rounded-lg border border-gray-200
                                   bg-white py-2.5 pl-9 pr-3 text-sm
                                   text-gray-900 placeholder:text-gray-400
                                   focus:border-gray-300
                                   focus:outline-none
                                   focus:ring-2 focus:ring-gray-100">

                    </div>


                    {{-- Filter --}}
                    <div class="relative" x-data="{ open: false }">

                        <button type="button" @click="open = !open"
                            class="inline-flex w-full items-center justify-center
                                   gap-2 rounded-lg border border-gray-200
                                   bg-white px-3 py-2.5 text-sm text-gray-600
                                   transition hover:bg-gray-50
                                   sm:w-auto">

                            <i class="ti ti-filter text-base"></i>

                            <span>
                                Filter
                            </span>

                            <i class="ti ti-chevron-down text-xs transition-transform"
                                :class="{ 'rotate-180': open }"></i>

                        </button>


                        {{-- Filter Dropdown --}}
                        <div x-show="open" x-cloak x-transition @click.outside="open = false"
                            class="absolute right-0 z-30 mt-2 w-56
                                   rounded-xl border border-gray-200
                                   bg-white p-2 shadow-lg">

                            <p
                                class="px-3 py-2 text-xs font-medium
                                       uppercase tracking-wide text-gray-400">
                                Sort / Filter
                            </p>


                            {{-- A-Z --}}
                            <button type="button"
                                @click="
                                    sort = 'az';
                                    open = false;
                                "
                                class="flex w-full items-center gap-3 rounded-lg
                                       px-3 py-2 text-sm text-gray-700
                                       transition hover:bg-gray-50"
                                :class="{ 'bg-gray-50': sort === 'az' }">

                                <i
                                    class="ti ti-sort-ascending
                                           text-base text-gray-400"></i>

                                <span>
                                    A–Z
                                </span>

                                <i x-show="sort === 'az'" class="ti ti-check ml-auto text-sm text-gray-700"></i>

                            </button>


                            {{-- Z-A --}}
                            <button type="button"
                                @click="
                                    sort = 'za';
                                    open = false;
                                "
                                class="flex w-full items-center gap-3 rounded-lg
                                       px-3 py-2 text-sm text-gray-700
                                       transition hover:bg-gray-50"
                                :class="{ 'bg-gray-50': sort === 'za' }">

                                <i
                                    class="ti ti-sort-descending
                                           text-base text-gray-400"></i>

                                <span>
                                    Z–A
                                </span>

                                <i x-show="sort === 'za'" class="ti ti-check ml-auto text-sm text-gray-700"></i>

                            </button>


                            <div class="my-1 border-t border-gray-100"></div>


                            {{-- By Name --}}
                            <button type="button"
                                @click="
                                    filter = 'name';
                                    open = false;
                                "
                                class="flex w-full items-center gap-3 rounded-lg
                                       px-3 py-2 text-sm text-gray-700
                                       transition hover:bg-gray-50"
                                :class="{ 'bg-gray-50': filter === 'name' }">

                                <i class="ti ti-user text-base text-gray-400"></i>

                                <span>
                                    By name
                                </span>

                                <i x-show="filter === 'name'" class="ti ti-check ml-auto text-sm text-gray-700"></i>

                            </button>


                            {{-- By Role --}}
                            <button type="button"
                                @click="
                                    filter = 'role';
                                    open = false;
                                "
                                class="flex w-full items-center gap-3 rounded-lg
                                       px-3 py-2 text-sm text-gray-700
                                       transition hover:bg-gray-50"
                                :class="{ 'bg-gray-50': filter === 'role' }">

                                <i
                                    class="ti ti-user-shield
                                           text-base text-gray-400"></i>

                                <span>
                                    By role
                                </span>

                                <i x-show="filter === 'role'" class="ti ti-check ml-auto text-sm text-gray-700"></i>

                            </button>


                            {{-- Role Filters --}}
                            <div x-show="filter === 'role'" x-cloak x-transition
                                class="mt-1 border-t border-gray-100 pt-1">

                                {{-- All roles --}}
                                <button type="button"
                                    @click="
                                        role = 'all';
                                        open = false;
                                    "
                                    class="flex w-full items-center gap-3
                                           rounded-lg px-3 py-2 text-sm
                                           text-gray-600 hover:bg-gray-50">

                                    <span class="ml-7">
                                        All roles
                                    </span>

                                    <i x-show="role === 'all'" class="ti ti-check ml-auto"></i>

                                </button>


                                {{-- Admin --}}
                                <button type="button"
                                    @click="
                                        role = 'admin';
                                        open = false;
                                    "
                                    class="flex w-full items-center gap-3
                                           rounded-lg px-3 py-2 text-sm
                                           text-gray-600 hover:bg-gray-50">

                                    <span class="ml-7">
                                        Admin
                                    </span>

                                    <i x-show="role === 'admin'" class="ti ti-check ml-auto"></i>

                                </button>


                                {{-- Supervisor --}}
                                <button type="button"
                                    @click="
                                        role = 'supervisor';
                                        open = false;
                                    "
                                    class="flex w-full items-center gap-3
                                           rounded-lg px-3 py-2 text-sm
                                           text-gray-600 hover:bg-gray-50">

                                    <span class="ml-7">
                                        Supervisor
                                    </span>

                                    <i x-show="role === 'supervisor'" class="ti ti-check ml-auto"></i>

                                </button>


                                {{-- Mechanic --}}
                                <button type="button"
                                    @click="
                                        role = 'mechanic';
                                        open = false;
                                    "
                                    class="flex w-full items-center gap-3
                                           rounded-lg px-3 py-2 text-sm
                                           text-gray-600 hover:bg-gray-50">

                                    <span class="ml-7">
                                        Mechanic
                                    </span>

                                    <i x-show="role === 'mechanic'" class="ti ti-check ml-auto"></i>

                                </button>

                            </div>


                            <div class="my-1 border-t border-gray-100"></div>


                            {{-- Reset --}}
                            <button type="button"
                                @click="
                                    reset();
                                    open = false;
                                "
                                class="flex w-full items-center gap-3
                                       rounded-lg px-3 py-2 text-sm
                                       text-gray-500
                                       transition hover:bg-gray-50">

                                <i class="ti ti-refresh text-base text-gray-400"></i>

                                Reset

                            </button>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     STAFF TABLE
                     ================================================= --}}
                <div class="overflow-hidden rounded-xl
                           border border-gray-200 bg-white">

                    {{-- Table Header --}}
                    <div
                        class="flex items-center justify-between
                               border-b border-gray-100 px-5 py-4">

                        <div>

                            <p class="font-medium">
                                Staff accounts
                            </p>

                            <p class="mt-1 text-xs text-gray-500">

                                <span x-text="filteredStaff.length"></span>

                                <span
                                    x-text="
                                        filteredStaff.length === 1
                                            ? 'staff member'
                                            : 'staff members'
                                    "></span>

                            </p>

                        </div>


                        {{-- Search Indicator --}}
                        <div x-show="search.trim() !== ''" x-cloak x-transition
                            class="hidden items-center gap-2
                                   text-xs text-gray-500 sm:flex">

                            <span>
                                Searching for
                            </span>

                            <span
                                class="rounded-md bg-gray-100 px-2 py-1
                                       font-medium text-gray-700"
                                x-text="'\'' + search + '\''"></span>

                        </div>

                    </div>


                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>

                                <tr
                                    class="border-b border-gray-100
                                           text-left text-gray-500">

                                    <th class="whitespace-nowrap px-5 py-3 font-normal">
                                        Staff
                                    </th>

                                    <th class="whitespace-nowrap px-5 py-3 font-normal">
                                        Email
                                    </th>

                                    <th class="whitespace-nowrap px-5 py-3 font-normal">
                                        Role
                                    </th>

                                    <th class="whitespace-nowrap px-5 py-3 font-normal">Status</th>

                                    <th class="whitespace-nowrap px-5 py-3 text-right font-normal">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                {{-- Staff Rows --}}
                                <template x-for="staff in paginatedStaff" :key="staff.id">

                                    <tr
                                        class="border-b border-gray-100
                                               transition hover:bg-gray-50">

                                        {{-- Staff --}}
                                        <td class="px-5 py-3">

                                            <div class="flex items-center gap-3">

                                                <div
                                                    class="flex h-9 w-9 shrink-0
                                                           items-center justify-center
                                                           rounded-full bg-gray-100">

                                                    <span aria-hidden="true" class="text-xs font-semibold text-gray-700"
                                                        x-text="staff.initials"></span>

                                                </div>


                                                <div>

                                                    <p class="font-medium text-gray-900" x-text="staff.full_name"></p>

                                                    <p class="text-xs text-gray-500"
                                                        x-text="'Staff #' + String(staff.id).padStart(3, '0')"></p>

                                                    <span x-show="staff.is_current_user"
                                                        class="inline-flex items-center gap-1
                                                            rounded-md bg-blue-50 px-1.5 py-0.5
                                                            text-[10px] font-medium text-blue-600">
                                                        <i class="ti ti-user-check text-xs"></i>
                                                        You
                                                    </span>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- Email --}}
                                        <td class="px-5 py-3 text-gray-600" x-text="staff.email"></td>


                                        {{-- Role --}}
                                        <td class="px-5 py-3">

                                            <span
                                                class="inline-flex rounded-md
                                                       px-2.5 py-1 text-xs
                                                       font-medium"
                                                :class="roleClass(staff.role)" x-text="formatRole(staff.role)"></span>

                                        </td>


                                        <td class="px-5 py-3">
                                            <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-medium"
                                                :class="staff.status === 'active' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'"
                                                x-text="staff.status === 'active' ? 'Active' : 'Disabled'"></span>
                                        </td>

                                        {{-- Action --}}
                                        <td class="px-5 py-3 text-right">

                                            <div class="flex items-center justify-end gap-2">

                                                {{-- UPDATE --}}
                                                <button type="button"
                                                    @click="
                                                        selectedStaff = { ...staff };
                                                        modal = 'update';
                                                    "
                                                    class="inline-flex items-center gap-1.5
                                                           rounded-lg border border-gray-200
                                                           bg-white px-3 py-2
                                                           text-xs font-medium text-gray-700
                                                           transition hover:bg-gray-50">

                                                    <i class="ti ti-edit text-sm"></i>

                                                    Update

                                                </button>


                                                <button type="button" x-show="!staff.is_current_user"
                                                    :popovertarget="'staff-status-' + staff.id"
                                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border px-3 py-2 text-xs font-medium"
                                                    :class="staff.status === 'active' ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-green-200 text-green-700 hover:bg-green-50'">
                                                    <i class="ti text-sm" :class="staff.status === 'active' ? 'ti-ban' : 'ti-user-check'"></i>
                                                    <span x-text="staff.status === 'active' ? 'Disable account' : 'Activate account'"></span>
                                                </button>

                                                {{-- Delete --}}
                                                <button type="button" x-show="!staff.is_current_user"
                                                    @click="
                                                        selectedStaff = staff;
                                                        modal = 'delete';
                                                    "
                                                    class="inline-flex items-center gap-1.5 rounded-lg
                                                        border border-red-200 bg-white px-3 py-2
                                                        text-xs font-medium text-red-600
                                                        transition hover:bg-red-50">
                                                    <i class="ti ti-trash text-sm"></i>
                                                    Delete
                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                </template>


                                {{-- No Results --}}
                                <tr x-show="filteredStaff.length === 0">

                                    <td colspan="5" class="px-5 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div
                                                class="flex h-12 w-12
                                                       items-center justify-center
                                                       rounded-full bg-gray-100">

                                                <i
                                                    class="ti ti-users
                                                           text-xl text-gray-400"></i>

                                            </div>


                                            <p
                                                class="mt-3 text-sm
                                                       font-medium text-gray-800">
                                                No staff found
                                            </p>


                                            <p
                                                class="mt-1 max-w-sm
                                                       text-xs text-gray-500">
                                                Try searching with a different
                                                name, email, or role.
                                            </p>


                                            <button type="button" @click="reset()"
                                                class="mt-4 text-xs
                                                       font-medium text-gray-700
                                                       underline
                                                       underline-offset-2
                                                       hover:text-gray-900">
                                                Clear filters
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <x-list-pagination label="Staff pages" page="page" pages="pageCount" />
                </div>

            </main>

        </div>

        {{-- =========================================================
             UPDATE MODAL
             ========================================================= --}}
        <div x-show="modal === 'update'" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center
                   bg-black/40 px-4">

            <div x-show="modal === 'update'" x-transition @click.outside="modal = null"
                class="w-full max-w-lg rounded-2xl
                       bg-white shadow-xl">

                {{-- Modal Header --}}
                <div
                    class="flex items-start justify-between
                           border-b border-gray-100 px-6 py-5">

                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Update staff
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Update the selected staff account.
                        </p>

                    </div>


                    <button type="button" @click="modal = null"
                        class="rounded-lg p-2 text-gray-400
                               hover:bg-gray-100 hover:text-gray-600">

                        <i class="ti ti-x text-lg"></i>

                    </button>

                </div>


                {{-- Update Form --}}
                <form method="POST"
                    @submit="confirmRoleChange($event)"
                    :action="selectedStaff
                        ?
                        '{{ url('/admin/staff') }}/' + selectedStaff.id :
                        '#'"
                    class="p-6">

                    @csrf
                    @method('PUT')


                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        {{-- First Name --}}
                        <div>

                            <label
                                class="mb-1.5 block text-sm font-medium
                                       text-gray-700">
                                First name
                            </label>

                            <input type="text" name="first_name" :value="selectedStaff?.first_name ?? ''" required
                                class="w-full rounded-lg border border-gray-200
                                       px-3 py-2.5 text-sm
                                       focus:border-gray-400
                                       focus:outline-none
                                       focus:ring-2 focus:ring-gray-100">

                        </div>


                        {{-- Last Name --}}
                        <div>

                            <label
                                class="mb-1.5 block text-sm font-medium
                                       text-gray-700">
                                Last name
                            </label>

                            <input type="text" name="last_name" :value="selectedStaff?.last_name ?? ''" required
                                class="w-full rounded-lg border border-gray-200
                                       px-3 py-2.5 text-sm
                                       focus:border-gray-400
                                       focus:outline-none
                                       focus:ring-2 focus:ring-gray-100">

                        </div>


                        {{-- Middle Name --}}
                        <div class="sm:col-span-2">

                            <label
                                class="mb-1.5 block text-sm font-medium
                                       text-gray-700">
                                Middle name
                            </label>

                            <input type="text" name="middle_name" :value="selectedStaff?.middle_name ?? ''"
                                class="w-full rounded-lg border border-gray-200
                                       px-3 py-2.5 text-sm
                                       focus:border-gray-400
                                       focus:outline-none
                                       focus:ring-2 focus:ring-gray-100">

                        </div>


                        {{-- Email --}}
                        <div class="sm:col-span-2">

                            <label
                                class="mb-1.5 block text-sm font-medium
                                       text-gray-700">
                                Email
                            </label>

                            <input type="email" name="email" :value="selectedStaff?.email ?? ''" required
                                class="w-full rounded-lg border border-gray-200
                                       px-3 py-2.5 text-sm
                                       focus:border-gray-400
                                       focus:outline-none
                                       focus:ring-2 focus:ring-gray-100">

                        </div>


                        {{-- Role --}}
                        <div class="sm:col-span-2">

                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Role
                            </label>

                            <select name="role" x-ref="staffRole" :value="selectedStaff?.role" required
                                :disabled="selectedStaff?.is_current_user"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5
                                    text-sm focus:border-gray-400 focus:outline-none
                                    focus:ring-2 focus:ring-gray-100
                                    disabled:cursor-not-allowed
                                    disabled:bg-gray-100
                                    disabled:text-gray-500">

                                <option value="admin">
                                    Admin
                                </option>

                                <option value="supervisor">
                                    Supervisor
                                </option>

                                <option value="mechanic">
                                    Mechanic
                                </option>

                            </select>


                            <input :disabled="!selectedStaff?.is_current_user" type="hidden" name="role"
                                :value="selectedStaff?.role ?? ''">


                            <p x-show="selectedStaff?.is_current_user" x-transition
                                class="mt-1.5 flex items-center gap-1.5 text-xs text-amber-600">

                                <i class="ti ti-lock text-sm"></i>

                                <span>
                                    Your role cannot be changed while you are logged in.
                                </span>

                            </p>

                        </div>

                    </div>


                    <button type="button" x-show="!selectedStaff?.is_current_user" @click="modal = 'password'"
                        class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gray-700 hover:underline">
                        <i class="ti ti-key" aria-hidden="true"></i>
                        Change password
                    </button>

                    {{-- Buttons --}}
                    <div class="mt-6 flex justify-end gap-2">

                        <button type="button" @click="modal = null"
                            class="rounded-lg border border-gray-200
                                   px-4 py-2.5 text-sm font-medium
                                   text-gray-600 hover:bg-gray-50">
                            Cancel
                        </button>


                        <button type="submit"
                            class="rounded-lg bg-gray-900
                                   px-4 py-2.5 text-sm font-medium
                                   text-white hover:bg-gray-800">
                            Save changes
                        </button>

                    </div>

                    <dialog x-ref="roleChangeDialog" aria-labelledby="confirm-role-title" aria-describedby="confirm-role-description"
                        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-white p-6 shadow-xl backdrop:bg-black/50">
                        <h2 id="confirm-role-title" class="text-lg font-semibold text-gray-900">
                            Change this account’s role?
                        </h2>
                        <div id="confirm-role-description" class="mt-3 space-y-2 text-sm text-gray-600">
                            <p class="break-words">
                                <strong class="text-gray-900" x-text="selectedStaff?.full_name"></strong>
                                (<span x-text="selectedStaff?.email"></span>)
                                will change from <span x-text="formatRole(selectedStaff?.role)"></span> to <strong x-text="formatRole(pendingRole)"></strong>.
                            </p>
                            <p x-show="pendingRole === 'admin'">This will let them manage staff accounts, change roles, and delete accounts.</p>
                        </div>
                        <div class="mt-6 flex flex-wrap justify-end gap-2">
                            <button type="button" autofocus @click="$refs.roleChangeDialog.close()"
                                class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" name="confirm_role_change" value="1"
                                class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800">
                                Confirm role change
                            </button>
                        </div>
                    </dialog>
                </form>

            </div>

        </div>


        <template x-if="modal === 'password'">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
                @keydown.escape.window="modal = null" @click.self="modal = null">
                <form method="POST" :action="selectedStaff.password_url" role="dialog" aria-modal="true"
                    aria-labelledby="change-password-title"
                    class="max-h-full w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                    @csrf
                    @method('PUT')

                    <h2 id="change-password-title" class="text-lg font-semibold text-gray-900">Change password</h2>
                    <p class="mt-1 break-words text-sm text-gray-600" x-text="selectedStaff.email"></p>

                    <label for="staff-current-password" class="mt-5 block text-sm font-medium text-gray-700">
                        Staff member’s current password
                    </label>
                    <x-password-toggle class="mt-1.5">
                        <input id="staff-current-password" type="password" x-bind:type="visible ? 'text' : 'password'" name="current_password" autocomplete="current-password"
                            required x-init="$nextTick(() => $el.focus())"
                            class="block w-full pr-12 rounded-lg border-gray-200 text-sm focus:border-gray-400 focus:ring-gray-100">
                    </x-password-toggle>

                    <label for="staff-password" class="mt-4 block text-sm font-medium text-gray-700">New password</label>
                    <x-password-toggle class="mt-1.5">
                        <input id="staff-password" type="password" x-bind:type="visible ? 'text' : 'password'" name="password" autocomplete="new-password"
                            required minlength="12" aria-describedby="staff-password-help"
                            class="block w-full pr-12 rounded-lg border-gray-200 text-sm focus:border-gray-400 focus:ring-gray-100">
                    </x-password-toggle>
                    <p id="staff-password-help" class="mt-2 text-sm text-gray-600">
                        Use at least 12 characters, including uppercase and lowercase letters, a number,
                        and a special character such as !, @, or #.
                    </p>

                    <label for="staff-password-confirmation" class="mt-4 block text-sm font-medium text-gray-700">
                        Confirm new password
                    </label>
                    <x-password-toggle class="mt-1.5">
                        <input id="staff-password-confirmation" type="password" x-bind:type="visible ? 'text' : 'password'" name="password_confirmation"
                            autocomplete="new-password" required
                            class="block w-full pr-12 rounded-lg border-gray-200 text-sm focus:border-gray-400 focus:ring-gray-100">
                    </x-password-toggle>

                    <div class="mt-6 flex justify-end gap-2">
                        <button type="button" @click="modal = 'update'"
                            class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800">
                            Save password
                        </button>
                    </div>
                </form>
            </div>
        </template>

        {{-- Account status confirmation --}}
        @foreach ($staffData as $account)
            @continue($account['is_current_user'])
            @php($disabling = $account['status'] === 'active')

            <div popover id="staff-status-{{ $account['id'] }}" role="dialog"
                aria-labelledby="staff-status-title-{{ $account['id'] }}"
                class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-6 shadow-xl backdrop:bg-black/40">
                <div class="flex items-start gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $disabling ? 'bg-amber-50' : 'bg-green-50' }}">
                        <i class="ti text-xl {{ $disabling ? 'ti-ban text-amber-600' : 'ti-user-check text-green-600' }}"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 id="staff-status-title-{{ $account['id'] }}" class="text-lg font-semibold text-gray-900">
                            {{ $disabling ? 'Disable staff account?' : 'Activate staff account?' }}
                        </h2>
                        <p class="mt-1 break-words text-sm text-gray-500">
                            Are you sure you want to {{ $disabling ? 'disable' : 'activate' }} the account for
                            <span class="font-medium text-gray-700">{{ $account['full_name'] }}</span>
                            ({{ $account['email'] }})?
                        </p>
                        <p class="mt-2 text-xs text-gray-500">
                            {{ $disabling ? 'They will lose access until an admin activates their account.' : 'They will be able to sign in again.' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ $account['status_url'] }}" class="mt-6 flex flex-wrap justify-end gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $disabling ? 'disabled' : 'active' }}">

                    <button type="button" autofocus popovertarget="staff-status-{{ $account['id'] }}" popovertargetaction="hide"
                        class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg px-4 py-2.5 text-sm font-medium text-white {{ $disabling ? 'bg-amber-700 hover:bg-amber-800' : 'bg-green-700 hover:bg-green-800' }}">
                        {{ $disabling ? 'Disable account' : 'Activate account' }}
                    </button>
                </form>
            </div>
        @endforeach

        {{-- =========================================================
             DELETE MODAL
             ========================================================= --}}
        <div x-show="modal === 'delete'" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center
                   bg-black/40 px-4">

            <div x-show="modal === 'delete'" x-transition @click.outside="modal = null"
                class="w-full max-w-md rounded-2xl
                       bg-white p-6 shadow-xl">

                <div class="flex items-start gap-4">

                    <div
                        class="flex h-11 w-11 shrink-0
                               items-center justify-center
                               rounded-full bg-red-50">

                        <i class="ti ti-trash text-xl text-red-600"></i>

                    </div>


                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Delete staff account?
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">

                            Are you sure you want to delete

                            <span class="font-medium text-gray-700" x-text="selectedStaff?.full_name ?? ''"></span>?

                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                            This action cannot be undone.
                        </p>

                    </div>

                </div>


                {{-- Delete Form --}}
                <form method="POST"
                    :action="selectedStaff
                        ?
                        '{{ url('/admin/staff') }}/' + selectedStaff.id :
                        '#'"
                    class="mt-6 flex justify-end gap-2">

                    @csrf
                    @method('DELETE')


                    <button type="button" @click="modal = null"
                        class="rounded-lg border border-gray-200
                               px-4 py-2.5 text-sm font-medium
                               text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>


                    <button type="submit"
                        class="rounded-lg bg-red-600
                               px-4 py-2.5 text-sm font-medium
                               text-white hover:bg-red-700">
                        Delete account
                    </button>

                </form>

            </div>

        </div>


        {{-- =========================================================
             ALPINE STAFF TABLE
             ========================================================= --}}
        <script>
            function staffTable() {

                return {

                    /*
                    |--------------------------------------------------------------------------
                    | Search / Filter
                    |--------------------------------------------------------------------------
                    */

                    search: '',

                    sort: 'az',

                    filter: 'all',

                    role: 'all',

                    page: 1,
                    perPage: 5,

                    init() {
                        for (const field of ['search', 'sort', 'role']) {
                            this.$watch(field, () => {
                                this.page = 1;
                            });
                        }
                    },

                    get pageCount() {
                        return Math.ceil(this.filteredStaff.length / this.perPage);
                    },

                    get paginatedStaff() {
                        const start = (this.page - 1) * this.perPage;

                        return this.filteredStaff.slice(start, start + this.perPage);
                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Modal
                    |--------------------------------------------------------------------------
                    |
                    | IMPORTANT:
                    | null = no modal is open
                    | 'update' = update modal
                    | 'password' = change password modal
                    | 'delete' = delete modal
                    |
                    */

                    modal: null,


                    /*
                    |--------------------------------------------------------------------------
                    | Selected Staff
                    |--------------------------------------------------------------------------
                    */

                    selectedStaff: null,

                    pendingRole: null,

                    confirmRoleChange(event) {
                        this.pendingRole = this.$refs.staffRole.value;

                        if (this.pendingRole !== this.selectedStaff.role && event.submitter?.name !== 'confirm_role_change') {
                            event.preventDefault();
                            this.$refs.roleChangeDialog.showModal();
                        }
                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Staff Data
                    |--------------------------------------------------------------------------
                    */

                    staff: @js($staffData),


                    /*
                    |--------------------------------------------------------------------------
                    | Filtered Staff
                    |--------------------------------------------------------------------------
                    */

                    get filteredStaff() {

                        let results = [...this.staff];


                        /*
                        |--------------------------------------------------------------------------
                        | Search
                        |--------------------------------------------------------------------------
                        */

                        const search = this.search
                            .toLowerCase()
                            .trim();


                        if (search) {

                            results = results.filter(staff => {

                                return (

                                    staff.full_name
                                    .toLowerCase()
                                    .includes(search)

                                    ||

                                    staff.email
                                    .toLowerCase()
                                    .includes(search)

                                    ||

                                    staff.role
                                    .toLowerCase()
                                    .includes(search)

                                );

                            });

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Role Filter
                        |--------------------------------------------------------------------------
                        */

                        if (this.role !== 'all') {
                            results = results.filter(staff => {
                                return staff.role === this.role;
                            });
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Sorting
                        |--------------------------------------------------------------------------
                        */

                        results.sort((a, b) => {
                            const nameA =
                                a.full_name.toLowerCase();

                            const nameB =
                                b.full_name.toLowerCase();

                            if (this.sort === 'za') {
                                return nameB.localeCompare(nameA);
                            }

                            return nameA.localeCompare(nameB);

                        });

                        return results;

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Format Role
                    |--------------------------------------------------------------------------
                    */

                    formatRole(role) {

                        if (!role) {
                            return '';
                        }

                        return role.charAt(0).toUpperCase() +
                            role.slice(1);

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Role Badge
                    |--------------------------------------------------------------------------
                    */

                    roleClass(role) {

                        if (role === 'admin') {

                            return 'bg-purple-50 text-purple-700';

                        }


                        if (role === 'supervisor') {

                            return 'bg-blue-50 text-blue-700';

                        }


                        if (role === 'mechanic') {

                            return 'bg-green-50 text-green-700';

                        }


                        return 'bg-gray-100 text-gray-700';

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | Reset
                    |--------------------------------------------------------------------------
                    */

                    reset() {

                        this.page = 1;
                        this.search = '';

                        this.sort = 'az';

                        this.filter = 'all';

                        this.role = 'all';

                    }

                };

            }
        </script>

    </div>

</x-app-layout>
