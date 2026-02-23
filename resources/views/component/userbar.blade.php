<div class="d-flex bg-black text-white justify-content-beetween p-3 ">
    <div >
        username <strong>{{ Auth::user()->name }}</strong>
    </div>
    <div >
        <a href="{{ route('logout')}}" class=" ml-3 btn btn-sm btn-outline-danger">Logout</a>
    </div>
</div>
