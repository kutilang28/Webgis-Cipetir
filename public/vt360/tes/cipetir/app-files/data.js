var APP_DATA = {
  "scenes": [
    {
      "id": "0-jembatan-jalan-cipetir-girang-start",
      "name": "Jembatan Jalan Cipetir Girang (start)",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": -2.4607926964985527,
          "pitch": 0.1875050966516909,
          "rotation": 5.497787143782138,
          "target": "1-persimpangan-jalan-cipetir-girang-menuju-persawahan"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "1-persimpangan-jalan-cipetir-girang-menuju-persawahan",
      "name": "Persimpangan Jalan Cipetir Girang menuju Persawahan",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "yaw": -2.641788054673283,
        "pitch": 0.22105396688612267,
        "fov": 1.2599180821480807
      },
      "linkHotspots": [
        {
          "yaw": -2.501039408254787,
          "pitch": 0.07398451045983023,
          "rotation": 0.7853981633974483,
          "target": "2-jalan-sawah-1"
        },
        {
          "yaw": -0.751991173005754,
          "pitch": 0.06531922108630184,
          "rotation": 0,
          "target": "0-jembatan-jalan-cipetir-girang-start"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "2-jalan-sawah-1",
      "name": "Jalan Sawah 1",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "yaw": 2.9349875437129214,
        "pitch": 0.20180866939479714,
        "fov": 1.2599180821480807
      },
      "linkHotspots": [
        {
          "yaw": -0.15630491057012463,
          "pitch": 0.18131234927735207,
          "rotation": 6.283185307179586,
          "target": "1-persimpangan-jalan-cipetir-girang-menuju-persawahan"
        },
        {
          "yaw": 2.8237592677846806,
          "pitch": 0.10372602398171438,
          "rotation": 0,
          "target": "3-jalan-sawah-2"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "3-jalan-sawah-2",
      "name": "Jalan Sawah 2",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "yaw": -2.9635025333626537,
        "pitch": 0.059968461455582656,
        "fov": 1.2599180821480807
      },
      "linkHotspots": [
        {
          "yaw": 0.11902552543072353,
          "pitch": 0.2026255752238324,
          "rotation": 0,
          "target": "2-jalan-sawah-1"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "4-persimpangan-jalan-cipetir---lebak-siuh-menuju-gang-desa-1",
      "name": "Persimpangan Jalan Cipetir - Lebak Siuh menuju Gang Desa 1",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": 2.252720131360477,
          "pitch": 0.14740796487783214,
          "rotation": 0,
          "target": "5-akses-gang-desa-1"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "5-akses-gang-desa-1",
      "name": "Akses Gang Desa 1",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": 2.1009498379048432,
          "pitch": 0.03672571542449532,
          "rotation": 0,
          "target": "4-persimpangan-jalan-cipetir---lebak-siuh-menuju-gang-desa-1"
        },
        {
          "yaw": -1.0621535169159255,
          "pitch": 0.21268737364843204,
          "rotation": 0,
          "target": "6-akses-gang-desa-2"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "6-akses-gang-desa-2",
      "name": "Akses Gang Desa 2",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": -0.5876827304879111,
          "pitch": -0.027743681737312897,
          "rotation": 0,
          "target": "5-akses-gang-desa-1"
        },
        {
          "yaw": -0.30869755326429704,
          "pitch": 0.17073576960767767,
          "rotation": 0.7853981633974483,
          "target": "7-area-pemukiman-warga"
        },
        {
          "yaw": -3.0005224455360757,
          "pitch": 0.38822053899535014,
          "rotation": 5.497787143782138,
          "target": "8-akses-gang-desa-3"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "7-area-pemukiman-warga",
      "name": "Area Pemukiman Warga",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": -3.02654377627346,
          "pitch": 0.13893252592825078,
          "rotation": 5.497787143782138,
          "target": "6-akses-gang-desa-2"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "8-akses-gang-desa-3",
      "name": "Akses Gang Desa 3",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": 1.6076901991399568,
          "pitch": 0.027411127197002116,
          "rotation": 0,
          "target": "6-akses-gang-desa-2"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "9-area-persawahan-menuju-area-kampung-tempoe-doeloe",
      "name": "Area Persawahan menuju Area Kampung Tempoe Doeloe",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": -2.8255907868153987,
          "pitch": 0.16928074890777545,
          "rotation": 5.497787143782138,
          "target": "10-persimpangan-area-kampung-tempoe-doeloe"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "10-persimpangan-area-kampung-tempoe-doeloe",
      "name": "Persimpangan Area Kampung Tempoe Doeloe",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": 2.7374444798957036,
          "pitch": 0.12135274467290813,
          "rotation": 0,
          "target": "11-area-pemukiman-warga-jalan-cipanday"
        },
        {
          "yaw": -1.7012958986169053,
          "pitch": 0.1947559072760967,
          "rotation": 0,
          "target": "9-area-persawahan-menuju-area-kampung-tempoe-doeloe"
        }
      ],
      "infoHotspots": []
    },
    {
      "id": "11-area-pemukiman-warga-jalan-cipanday",
      "name": "Area Pemukiman Warga Jalan Cipanday",
      "levels": [
        {
          "tileSize": 256,
          "size": 256,
          "fallbackOnly": true
        },
        {
          "tileSize": 512,
          "size": 512
        },
        {
          "tileSize": 512,
          "size": 1024
        },
        {
          "tileSize": 512,
          "size": 2048
        }
      ],
      "faceSize": 2000,
      "initialViewParameters": {
        "pitch": 0,
        "yaw": 0,
        "fov": 1.5707963267948966
      },
      "linkHotspots": [
        {
          "yaw": 2.8797290271005416,
          "pitch": 0.16775482215251358,
          "rotation": 0,
          "target": "10-persimpangan-area-kampung-tempoe-doeloe"
        }
      ],
      "infoHotspots": []
    }
  ],
  "name": "Project Title",
  "settings": {
    "mouseViewMode": "drag",
    "autorotateEnabled": true,
    "fullscreenButton": false,
    "viewControlButtons": true
  }
};
