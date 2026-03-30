<x-layout>

<x-slot:heading>
    User Page
</x-slot:heading>

<div class="text-white">
  <div class="px-4 sm:px-0">
    <h3 class="text-base font-semibold">User Information</h3>
    <p class="mt-1 max-w-2xl text-sm text-gray-300">Personal details and application.</p>
  </div>

  <div class="mt-6 border-t border-gray-600">
    <dl class="divide-y divide-gray-600">

      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium">Full name</dt>
        <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">{{$user['name']}}</dd>
      </div>

      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium">Department</dt>
        <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">{{$user['department']}}</dd>
      </div>

      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium">Email address</dt>
        <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">BarzEmad@vanafurniture.com</dd>
      </div>

      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium">Salary expectation</dt>
        <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">$120,000</dd>
      </div>

      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium">About</dt>
        <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
          Fugiat ipsum ipsum deserunt culpa aute sint do nostrud anim incididunt...
        </dd>
      </div>

    </dl>
  </div>
</div>

</x-layout>