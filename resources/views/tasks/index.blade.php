<x-global-layout>
    <div>
        <h1>Tasks</h1>
        <form method="post" action={{ route('logout') }}>
            @csrf
            <button><- Log Out</button>
        </form>
    </div>
</x-global-layout>