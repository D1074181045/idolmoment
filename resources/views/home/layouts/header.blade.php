<nav class="navbar navbar-expand-md navbar-light bg-dark-blue fixed-top" style="padding: 0;">
    <span class="navbar-logo" style="padding: 10px 1rem;"><b style="font-size: 20px;user-select: none;color: white;">偶像時刻</b></span>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"
            style="width: 100px;">
            <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="navbar-collapse" style="user-select: none;padding: 0.5rem 0;">
            <lightswitch></lightswitch>
            <ul class="nav navbar-nav navbar-brand nav-t" style="margin: auto;">
                <li class="nav-item">
                    <router-link class="nav-link" :to="{ name: 'index' }" exact>我的偶像</router-link>
                </li>
                <li class="nav-item">
                    <router-link class="nav-link" :to="{ name: 'active-idol' }" exact>活躍偶像</router-link>
                </li>
                <li class="nav-item">
                    <router-link class="nav-link" :to="{ name: 'rebirth' }" exact>偶像轉生</router-link>
                </li>
                <li class="nav-item">
                    <router-link class="nav-link" :to="{ name: 'casebook' }" exact>案件簿
                        <span class="badge badge-danger" v-if="this.open_cases" v-text="this.open_cases"></span>
                    </router-link>
                </li>
                <li class="nav-item">
                    <router-link class="nav-link" :to="{ name: 'chatroom' }" exact>聊天室</router-link>
                </li>
            </ul>
            @if ($self_name)
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle nav-link-red" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                          style="background-color: #ffffff00;">
                        {{ $self_name }}
                    </span>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <router-link tag="span" style="cursor: pointer;" class="dropdown-item nav-link-red"
                                         :to="{ name: 'update.password' }" exact>修改密碼
                            </router-link>
                            <router-link tag="span" style="cursor: pointer;" class="dropdown-item nav-link-red"
                                         :to="{ name: 'verification.send' }" exact>郵件驗證
                            </router-link>
                            @if ($self_name === 'administrator')
                                <a class="dropdown-item nav-link-red" style="cursor: pointer;"
                                      href="{{ route('management.index') }}">管理員頁面</a>
                            @endif
                            <span class="dropdown-item nav-link-red" id="logout" style="cursor: pointer;"
                                  v-on:click="this.logout">登出</span>
                        </div>
                    </li>
                </ul>
            @endif
        </div>
    </div>
    <div id="prompt" style="position: absolute;bottom: 0;" v-if="this.prompt_msg">
        <div id="prompt_msg" style="position: fixed;left: 0;right: 0;"
             :class="{'alert-danger':this.prompt_type === 'danger',
                      'alert-success':this.prompt_type === 'success'}">
            <marquee scrollamount="10" behavior="alternate" v-text="this.prompt_msg"></marquee>
        </div>
    </div>
</nav>
