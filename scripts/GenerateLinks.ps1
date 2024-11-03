




[System.Collections.Arraylist]$list = [System.Collections.ArrayList]::new()

[PsCustomObject]$obj = @{
     Name = 'QBittorrentVPN'
     Link = 'http://10.0.0.111:8080/'
     Image = "localservers/qbittorrentvpn/menu.png"
     Icon = "localservers/qbittorrentvpn/menu.png"
     Description = 'qbittorrentvpn downloader'
}

[void]$list.Add($obj)

[PsCustomObject]$obj = @{
     Name = 'Torrents-Tracker'
     Link = 'http://10.0.0.111:7070/tracker/'
     Image = "localservers/tracker/menu.png"
     Icon = "localservers/tracker/menu.png"
     Description = 'Torrents Tracker tool - To search movies'
}

[void]$list.Add($obj)

[PsCustomObject]$obj = @{
     Name = 'Portainer'
     Link = 'https://mini:9443/#!/auth'
     Image = "localservers/portainer/menu.png"
     Icon = "localservers/portainer/menu.png"
     Description = 'Portainer'
}

[void]$list.Add($obj)

[PsCustomObject]$obj = @{
     Name = 'Grafana'
     Link = 'http://10.0.0.111:3000/login'
     Image = "localservers/grafana/menu.png"
     Icon = "localservers/grafana/menu.png"
     Description = 'grafana'
}

[void]$list.Add($obj)

$RootPath = (Resolve-Path "$PSScriptRoot\..").Path
$LinksPath = Join-Path $RootPath "links.json"
$list | ConvertTo-Json | Set-Content $LinksPath