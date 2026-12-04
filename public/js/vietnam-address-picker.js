/**
 * NhaTroTot - Vietnam Address & Interactive Map Location Picker
 * Hỗ trợ: Cascade Dropdown (Tỉnh -> Quận -> Phường), Autocomplete, Leaflet Pinning,
 * Reverse Geocoding, Định vị GPS và Tự động tính toán tiện ích lân cận.
 */

const VIETNAM_ADMIN_DATA = {
    "TP. Hồ Chí Minh": {
        districts: {
            "Quận 1": {
                coords: [10.7756, 106.7004],
                wards: ["Bến Nghé", "Bến Thành", "Cô Giang", "Cầu Kho", "Cầu Ông Lãnh", "Đa Kao", "Nguyễn Cư Trinh", "Nguyễn Thái Bình", "Phạm Ngũ Lão", "Tân Định"]
            },
            "Quận 3": {
                coords: [10.7844, 106.6844],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 9", "Phường 11", "Phường 12", "Phường 14", "Võ Thị Sáu"]
            },
            "Quận 4": {
                coords: [10.7600, 106.7020],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 6", "Phường 8", "Phường 9", "Phường 10", "Phường 13", "Phường 14", "Phường 15", "Phường 16", "Phường 18"]
            },
            "Quận 5": {
                coords: [10.7554, 106.6667],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14"]
            },
            "Quận 6": {
                coords: [10.7480, 106.6350],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14"]
            },
            "Quận 7": {
                coords: [10.7340, 106.7150],
                wards: ["Tân Thuận Đông", "Tân Thuận Tây", "Tân Kiểng", "Tân Hưng", "Bình Thuận", "Tân Quy", "Phú Thuận", "Tân Phú", "Tân Phong", "Phú Mỹ"]
            },
            "Quận 8": {
                coords: [10.7400, 106.6740],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15", "Phường 16"]
            },
            "Quận 10": {
                coords: [10.7721, 106.6630],
                wards: ["Phường 1", "Phường 2", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15"]
            },
            "Quận 11": {
                coords: [10.7630, 106.6500],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15", "Phường 16"]
            },
            "Quận 12": {
                coords: [10.8670, 106.6410],
                wards: ["An Phú Đông", "Đông Hưng Thuận", "Hiệp Thành", "Tân Chánh Hiệp", "Tân Hưng Thuận", "Tân Thới Hiệp", "Tân Thới Nhất", "Thạnh Lộc", "Thạnh Xuân", "Thới An", "Trung Mỹ Tây"]
            },
            "Bình Thạnh": {
                coords: [10.8016, 106.7118],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 5", "Phường 6", "Phường 7", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15", "Phường 17", "Phường 19", "Phường 21", "Phường 22", "Phường 24", "Phường 25", "Phường 26", "Phường 27", "Phường 28"]
            },
            "Gò Vấp": {
                coords: [10.8350, 106.6830],
                wards: ["Phường 1", "Phường 3", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15", "Phường 16", "Phường 17"]
            },
            "Phú Nhuận": {
                coords: [10.7995, 106.6820],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 13", "Phường 15", "Phường 17"]
            },
            "Tân Bình": {
                coords: [10.8010, 106.6540],
                wards: ["Phường 1", "Phường 2", "Phường 3", "Phường 4", "Phường 5", "Phường 6", "Phường 7", "Phường 8", "Phường 9", "Phường 10", "Phường 11", "Phường 12", "Phường 13", "Phường 14", "Phường 15"]
            },
            "Tân Phú": {
                coords: [10.7900, 106.6280],
                wards: ["Hiệp Tân", "Hòa Thạnh", "Phú Thạnh", "Phú Thọ Hòa", "Phú Trung", "Sơn Kỳ", "Tân Quý", "Tân Sơn Nhì", "Tân Thành", "Tân Thới Hòa", "Tây Thạnh"]
            },
            "Bình Tân": {
                coords: [10.7450, 106.6080],
                wards: ["An Lạc", "An Lạc A", "Bình Hưng Hòa", "Bình Hưng Hòa A", "Bình Hưng Hòa B", "Bình Trị Đông", "Bình Trị Đông A", "Bình Trị Đông B", "Tân Tạo", "Tân Tạo A"]
            },
            "TP. Thủ Đức": {
                coords: [10.8510, 106.7720],
                wards: ["Bình Chiểu", "Bình Thọ", "Hiệp Bình Chánh", "Hiệp Bình Phước", "Linh Chiểu", "Linh Đông", "Linh Tây", "Linh Trung", "Linh Xuân", "Tam Bình", "Tam Phú", "Trường Thọ", "Long Bình", "Long Phước", "Long Thạnh Mỹ", "Long Trường", "Phú Hữu", "Phước Bình", "Phước Long A", "Phước Long B", "Tăng Nhơn Phú A", "Tăng Nhơn Phú B", "Tân Phú", "Thảo Điền", "An Phú", "An Khánh", "Thủ Thiêm", "An Lợi Đông", "Cát Lái", "Thạnh Mỹ Lợi"]
            },
            "Hóc Môn": {
                coords: [10.8840, 106.5920],
                wards: ["Thị trấn Hóc Môn", "Bà Điểm", "Đông Thạnh", "Nhị Bình", "Tân Hiệp", "Tân Thới Nhì", "Tân Xuân", "Thới Tam Thôn", "Trung Chánh", "Xuân Thới Đông", "Xuân Thới Sơn", "Xuân Thới Thượng"]
            },
            "Bình Chánh": {
                coords: [10.7100, 106.5800],
                wards: ["Thị trấn Tân Túc", "An Phú Tây", "Bình Chánh", "Bình Hưng", "Bình Lợi", "Đa Phước", "Hưng Long", "Lê Minh Xuân", "Phạm Văn Hai", "Phong Phú", "Quy Đức", "Tân Kiên", "Tân Nhựt", "Tân Quý Tây", "Vĩnh Lộc A", "Vĩnh Lộc B"]
            },
            "Nhà Bè": {
                coords: [10.6950, 106.7290],
                wards: ["Thị trấn Nhà Bè", "Hiệp Phước", "Long Thới", "Nhơn Đức", "Phú Xuân", "Phước Kiển", "Phước Lộc"]
            },
            "Củ Chi": {
                coords: [11.0060, 106.4940],
                wards: ["Thị trấn Củ Chi", "An Nhơn Tây", "An Phú", "Bình Mỹ", "Hòa Phú", "Nhuận Đức", "Phạm Văn Cội", "Phú Hòa Đông", "Tân An Hội", "Tân Thông Hội", "Trung An", "Trung Lập Hạ", "Trung Lập Thượng"]
            },
            "Cần Giờ": {
                coords: [10.4100, 106.9500],
                wards: ["Thị trấn Cần Thạnh", "An Thới Đông", "Bình Khánh", "Long Hòa", "Lý Nhơn", "Tam Thôn Hiệp", "Thạnh An"]
            }
        }
    },
    "Hà Nội": {
        districts: {
            "Cầu Giấy": { coords: [21.0333, 105.7939], wards: ["Dịch Vọng", "Dịch Vọng Hậu", "Mai Dịch", "Nghĩa Đô", "Nghĩa Tân", "Quan Hoa", "Trung Hòa", "Yên Hòa"] },
            "Đống Đa": { coords: [21.0167, 105.8250], wards: ["Cát Linh", "Hàng Bột", "Khâm Thiên", "Khương Thượng", "Kim Liên", "Láng Hạ", "Láng Thượng", "Nam Đồng", "Ô Chợ Dừa", "Phương Liên", "Phương Mai", "Quang Trung", "Quốc Tử Giám", "Thịnh Quang", "Thổ Quan", "Trung Liệt", "Trung Phụng", "Trung Tự", "Văn Chương", "Văn Miếu"] },
            "Hai Bà Trưng": { coords: [21.0050, 105.8500], wards: ["Bách Khoa", "Bạch Đằng", "Bạch Mai", "Cầu Dền", "Đống Mác", "Đồng Nhân", "Đồng Tâm", "Lê Đại Hành", "Minh Khai", "Nguyễn Du", "Phạm Đình Hổ", "Phố Huế", "Quỳnh Lôi", "Quỳnh Mai", "Thanh Lương", "Thanh Nhàn", "Trương Định", "Vĩnh Tuy"] },
            "Ba Đình": { coords: [21.0333, 105.8333], wards: ["Cống Vị", "Điện Biên", "Đội Cấn", "Giảng Võ", "Kim Mã", "Liễu Giai", "Ngọc Hà", "Ngọc Khánh", "Nguyễn Trung Trực", "Phúc Xá", "Quán Thánh", "Thành Công", "Trúc Bạch", "Vĩnh Phúc"] },
            "Nam Từ Liêm": { coords: [21.0125, 105.7653], wards: ["Cầu Diễn", "Đại Mỗ", "Mễ Trì", "Mỹ Đình 1", "Mỹ Đình 2", "Phú Đô", "Tây Mỗ", "Trung Văn", "Xuân Phương"] },
            "Thanh Xuân": { coords: [20.9950, 105.8050], wards: ["Hạ Đình", "Khương Đình", "Khương Mai", "Khương Trung", "Kim Giang", "Nhân Chính", "Phương Liệt", "Thanh Xuân Bắc", "Thanh Xuân Nam", "Thanh Xuân Trung", "Thượng Đình"] },
            "Hà Đông": { coords: [20.9700, 105.7700], wards: ["Hà Cầu", "La Khê", "Mộ Lao", "Nguyễn Trãi", "Phú La", "Phúc La", "Quang Trung", "Vạn Phúc", "Văn Quán", "Yên Nghĩa"] }
        }
    },
    "Đà Nẵng": {
        districts: {
            "Hải Châu": { coords: [16.0544, 108.2208], wards: ["Bình Hiên", "Bình Thuận", "Hải Châu 1", "Hải Châu 2", "Hòa Cường Bắc", "Hòa Cường Nam", "Hòa Thuận Đông", "Hòa Thuận Tây", "Nam Dương", "Phước Ninh", "Thạch Thang", "Thanh Bình", "Thuận Phước"] },
            "Thanh Khê": { coords: [16.0620, 108.1880], wards: ["An Khê", "Chính Gián", "Hòa Khê", "Tam Thuận", "Tân Chính", "Thạc Gián", "Thanh Khê Đông", "Thanh Khê Tây", "Vĩnh Trung", "Xuân Hà"] },
            "Sơn Trà": { coords: [16.0910, 108.2450], wards: ["An Hải Bắc", "An Hải Đông", "An Hải Tây", "Mân Thái", "Nại Hiên Đông", "Phước Mỹ", "Thọ Quang"] },
            "Ngũ Hành Sơn": { coords: [16.0120, 108.2560], wards: ["Hòa Hải", "Hòa Quý", "Khuê Mỹ", "Mỹ An"] },
            "Liên Chiểu": { coords: [16.0880, 108.1450], wards: ["Hòa Hiệp Bắc", "Hòa Hiệp Nam", "Hòa Khánh Bắc", "Hòa Khánh Nam", "Hòa Minh"] }
        }
    },
    "Bình Dương": {
        districts: {
            "Thủ Dầu Một": { coords: [10.9805, 106.6519], wards: ["Chánh Mỹ", "Chánh Nghĩa", "Định Hòa", "Hiệp An", "Hiệp Thành", "Hòa Phú", "Phú Cường", "Phú Hòa", "Phú Lợi", "Phú Mỹ", "Phú Tân", "Phú Thọ", "Tân An", "Tương Bình Hiệp"] },
            "Thuận An": { coords: [10.9250, 106.6990], wards: ["An Phú", "An Thạnh", "Bình Chuẩn", "Bình Hòa", "Bình Nhâm", "Hưng Định", "Lái Thiêu", "Thuận Giao", "Vĩnh Phú"] },
            "Dĩ An": { coords: [10.9067, 106.7694], wards: ["An Bình", "Bình An", "Bình Thắng", "Dĩ An", "Đông Hòa", "Tân Bình", "Tân Đông Hiệp"] }
        }
    },
    "Cần Thơ": {
        districts: {
            "Ninh Kiều": { coords: [10.0340, 105.7720], wards: ["An Bình", "An Cư", "An Hòa", "An Khánh", "An Nghiệp", "Cái Khế", "Hưng Lợi", "Tân An", "Thới Bình", "Xuân Khánh"] },
            "Cái Răng": { coords: [9.9960, 105.7950], wards: ["Ba Láng", "Hưng Phú", "Hưng Thạnh", "Lê Bình", "Phú Thứ", "Tân Phú"] }
        }
    }
};

const LANDMARKS_DATA = [
    { name: "ĐH Bách Khoa TP.HCM (Q.10)", lat: 10.7721, lng: 106.6579, type: "edu" },
    { name: "Làng ĐH Quốc Gia (Thủ Đức)", lat: 10.8700, lng: 106.8030, type: "edu" },
    { name: "ĐH Kinh Tế UEH (Q.3)", lat: 10.7828, lng: 106.6961, type: "edu" },
    { name: "ĐH Sư Phạm Kỹ Thuật (Thủ Đức)", lat: 10.8510, lng: 106.7720, type: "edu" },
    { name: "ĐH Công Nghiệp IUH (Gò Vấp)", lat: 10.8222, lng: 106.6875, type: "edu" },
    { name: "ĐH Tôn Đức Thắng (Q.7)", lat: 10.7325, lng: 106.6992, type: "edu" },
    { name: "ĐH Khoa Học Tự Nhiên (Q.5)", lat: 10.7628, lng: 106.6825, type: "edu" },
    { name: "ĐH Hutech (Bình Thạnh)", lat: 10.8013, lng: 106.7145, type: "edu" },
    { name: "CĐ Công nghệ TT ITC (Tân Phú)", lat: 10.7747, lng: 106.6344, type: "edu" },
    { name: "Chợ Bến Thành (Quận 1)", lat: 10.7725, lng: 106.6980, type: "market" },
    { name: "Ngã Tư Hàng Xanh (Bình Thạnh)", lat: 10.8016, lng: 106.7118, type: "traffic" },
    { name: "Sân bay Tân Sơn Nhất", lat: 10.8185, lng: 106.6588, type: "airport" },
    { name: "Aeon Mall Tân Phú", lat: 10.8011, lng: 106.6166, type: "mall" },
    { name: "Bến xe Miền Tây (Bình Tân)", lat: 10.7420, lng: 106.6150, type: "bus" }
];

class VietnamAddressPicker {
    constructor(config) {
        this.config = Object.assign({
            mapId: 'pickerMap',
            citySelectId: 'selectCity',
            districtSelectId: 'selectDistrict',
            wardSelectId: 'selectWard',
            streetInputId: 'streetAddressInput',
            addressInputId: 'address',
            latInputId: 'inputLat',
            lngInputId: 'inputLng',
            previewId: 'pinCoordsPreview',
            reverseNoticeId: 'reverseGeoNotice',
            landmarksBoxId: 'nearbyLandmarksList',
            autocompleteListId: 'autocompleteList',
            overlaySearchId: 'mapOverlaySearch',
            overlayResultsId: 'mapOverlayResults',
            btnMyPosId: 'btnMyPos',
            initialCity: 'TP. Hồ Chí Minh',
            initialDistrict: '',
            initialWard: '',
            initialStreet: '',
            initialAddress: '',
            initialLat: 10.7721,
            initialLng: 106.6579,
        }, config);

        this.map = null;
        this.marker = null;
        this.approxCircle = null;
        this.debounceTimer = null;

        this.init();
    }

    init() {
        this.cacheDom();
        this.populateDistricts(this.config.initialCity, this.config.initialDistrict);
        this.populateWards(this.config.initialCity, this.config.initialDistrict, this.config.initialWard);
        if (this.config.initialStreet && this.dom.streetInput) {
            this.dom.streetInput.value = this.config.initialStreet;
        } else if (this.config.initialAddress && this.dom.streetInput && !this.dom.streetInput.value) {
            const firstPart = this.config.initialAddress.split(',')[0].trim();
            if (firstPart && !firstPart.startsWith('Phường') && !firstPart.startsWith('Quận')) {
                this.dom.streetInput.value = firstPart;
            }
        }
        this.bindEvents();
        this.initMap();
        this.syncFullAddress();
        this.updatePrivacyCardsHighlight();
        this.updateNearbyLandmarks(this.currentLat(), this.currentLng());
    }

    cacheDom() {
        this.dom = {
            citySelect: document.getElementById(this.config.citySelectId),
            districtSelect: document.getElementById(this.config.districtSelectId),
            wardSelect: document.getElementById(this.config.wardSelectId),
            streetInput: document.getElementById(this.config.streetInputId),
            addressInput: document.getElementById(this.config.addressInputId),
            addressLivePreview: document.getElementById('addressLivePreview'),
            btnToggleManualAddress: document.getElementById('btnToggleManualAddress'),
            manualAddressWrapper: document.getElementById('manualAddressWrapper'),
            latInput: document.getElementById(this.config.latInputId),
            lngInput: document.getElementById(this.config.lngInputId),
            preview: document.getElementById(this.config.previewId),
            reverseNotice: document.getElementById(this.config.reverseNoticeId),
            landmarksBox: document.getElementById(this.config.landmarksBoxId),
            autocompleteList: document.getElementById(this.config.autocompleteListId),
            overlaySearch: document.getElementById(this.config.overlaySearchId),
            overlayResults: document.getElementById(this.config.overlayResultsId),
            quickLandmarkSelect: document.getElementById('quickLandmarkSelect'),
            btnMyPos: document.getElementById(this.config.btnMyPosId),
            btnSyncAddress: document.getElementById('btnSyncAddress'),
            btnGeocodeStreet: document.getElementById('btnGeocodeStreet'),
            btnMapSearchExec: document.getElementById('btnMapSearchExec'),
            privacyRadios: document.querySelectorAll('input[name="location_privacy"]'),
        };
    }

    currentLat() {
        return parseFloat(this.dom.latInput?.value) || this.config.initialLat;
    }

    currentLng() {
        return parseFloat(this.dom.lngInput?.value) || this.config.initialLng;
    }

    populateDistricts(city, selectedDistrict = '') {
        if (!this.dom.districtSelect) return;
        const cityData = VIETNAM_ADMIN_DATA[city];
        this.dom.districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';

        if (cityData && cityData.districts) {
            Object.keys(cityData.districts).forEach(dist => {
                const opt = document.createElement('option');
                opt.value = dist;
                opt.textContent = dist;
                if (dist.toLowerCase() === (selectedDistrict || '').toLowerCase()) {
                    opt.selected = true;
                }
                this.dom.districtSelect.appendChild(opt);
            });
        }
    }

    populateWards(city, district, selectedWard = '') {
        if (!this.dom.wardSelect) return;
        this.dom.wardSelect.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
        if (!district) return;

        const cityData = VIETNAM_ADMIN_DATA[city];
        if (cityData && cityData.districts && cityData.districts[district]) {
            const wards = cityData.districts[district].wards || [];
            wards.forEach(w => {
                const opt = document.createElement('option');
                opt.value = w;
                opt.textContent = w;
                if (w.toLowerCase() === (selectedWard || '').toLowerCase()) {
                    opt.selected = true;
                }
                this.dom.wardSelect.appendChild(opt);
            });
        }
    }

    bindEvents() {
        // Thay đổi Tỉnh/Thành
        this.dom.citySelect?.addEventListener('change', (e) => {
            const city = e.target.value;
            this.populateDistricts(city);
            this.populateWards(city, '');
            this.syncFullAddress();
        });

        // Thay đổi Quận/Huyện -> Di chuyển bản đồ đến trung tâm quận
        this.dom.districtSelect?.addEventListener('change', (e) => {
            const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
            const district = e.target.value;
            this.populateWards(city, district);
            this.syncFullAddress();

            const cityData = VIETNAM_ADMIN_DATA[city];
            if (cityData && cityData.districts && cityData.districts[district]) {
                const coords = cityData.districts[district].coords;
                if (coords) {
                    this.setMapCoords(coords[0], coords[1], 15);
                    this.reverseGeocode(coords[0], coords[1], false);
                }
            }
        });

        // Chọn nhanh điểm mốc / trường ĐH (giống Tìm phòng)
        this.dom.quickLandmarkSelect?.addEventListener('change', (e) => {
            const sel = e.target;
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.lat && opt.dataset.lng) {
                const lat = parseFloat(opt.dataset.lat);
                const lng = parseFloat(opt.dataset.lng);
                const district = opt.dataset.district || '';
                this.setMapCoords(lat, lng, 17);
                if (district && this.dom.districtSelect) {
                    for (let i = 0; i < this.dom.districtSelect.options.length; i++) {
                        if (this.dom.districtSelect.options[i].value.toLowerCase().includes(district.toLowerCase())) {
                            this.dom.districtSelect.selectedIndex = i;
                            const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
                            this.populateWards(city, this.dom.districtSelect.options[i].value);
                            break;
                        }
                    }
                }
                this.reverseGeocode(lat, lng, false);
            }
        });

        // Thay đổi Phường/Xã
        this.dom.wardSelect?.addEventListener('change', () => {
            this.syncFullAddress();
        });

        // Nhập Số nhà / Đường
        this.dom.streetInput?.addEventListener('input', (e) => {
            this.syncFullAddress();
            this.handleStreetAutocomplete(e.target.value);
        });

        // Nút bấm làm mới / đồng bộ địa chỉ
        this.dom.btnSyncAddress?.addEventListener('click', () => {
            this.syncFullAddress(true);
        });

        // Nút bấm định vị từ số nhà
        this.dom.btnGeocodeStreet?.addEventListener('click', () => {
            this.geocodeStreetAddress();
        });

        // Nhập tọa độ trực tiếp
        this.dom.latInput?.addEventListener('change', () => this.handleManualCoordsChange());
        this.dom.lngInput?.addEventListener('change', () => this.handleManualCoordsChange());

        // Lấy vị trí GPS thiết bị
        this.dom.btnMyPos?.addEventListener('click', () => this.getMyCurrentLocation());

        // Overlay Map Search
        this.dom.overlaySearch?.addEventListener('input', (e) => {
            this.handleOverlaySearch(e.target.value);
        });
        this.dom.overlaySearch?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.dom.overlaySearch.value) {
                    this.handleOverlaySearch(this.dom.overlaySearch.value, true);
                }
            }
        });
        this.dom.btnMapSearchExec?.addEventListener('click', () => {
            if (this.dom.overlaySearch?.value) {
                this.handleOverlaySearch(this.dom.overlaySearch.value, true);
            }
        });

        // Toggle mở ô nhập tay địa chỉ
        this.dom.btnToggleManualAddress?.addEventListener('click', () => {
            if (this.dom.manualAddressWrapper) {
                const isHidden = this.dom.manualAddressWrapper.style.display === 'none' || !this.dom.manualAddressWrapper.style.display;
                this.dom.manualAddressWrapper.style.display = isHidden ? 'block' : 'none';
                if (isHidden && this.dom.addressInput) {
                    this.dom.addressInput.focus();
                }
            }
        });

        // Khi người dùng trực tiếp sửa chuỗi address trong ô input
        this.dom.addressInput?.addEventListener('input', (e) => {
            const val = e.target.value.trim();
            if (this.dom.addressLivePreview) {
                if (val) {
                    this.dom.addressLivePreview.innerHTML = `
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                            <span class="text-dark fw-bold">${val}</span>
                            <span class="badge bg-secondary-subtle text-secondary py-1 px-2 rounded-pill small fw-normal"><i class="bi bi-pencil me-1"></i>Đã sửa tay</span>
                        </div>
                    `;
                } else {
                    this.dom.addressLivePreview.innerHTML = `<span class="text-muted fst-italic"><i class="bi bi-info-circle me-1"></i>Chưa có địa chỉ. Vui lòng chọn quận/huyện hoặc cắm ghim trên bản đồ...</span>`;
                }
            }
        });

        // Thay đổi chế độ bảo mật vị trí
        this.dom.privacyRadios?.forEach(radio => {
            radio.addEventListener('change', () => {
                this.updatePrivacyCircle();
                this.updatePrivacyCardsHighlight();
            });
        });

        // Click vào card radio để kích hoạt
        document.querySelectorAll('.privacy-option-card').forEach(card => {
            card.addEventListener('click', () => {
                setTimeout(() => {
                    this.updatePrivacyCircle();
                    this.updatePrivacyCardsHighlight();
                }, 10);
            });
        });

        // Đảm bảo đồng bộ địa chỉ trước khi submit form
        const parentForm = this.dom.addressInput?.closest('form');
        parentForm?.addEventListener('submit', () => {
            if (!this.dom.addressInput?.value.trim()) {
                this.syncFullAddress(true);
            }
        });

        // Đóng dropdown khi click ra ngoài
        document.addEventListener('click', (e) => {
            if (!this.dom.streetInput?.contains(e.target) && !this.dom.autocompleteList?.contains(e.target)) {
                if (this.dom.autocompleteList) this.dom.autocompleteList.style.display = 'none';
            }
            if (!this.dom.overlaySearch?.contains(e.target) && !this.dom.overlayResults?.contains(e.target)) {
                if (this.dom.overlayResults) this.dom.overlayResults.style.display = 'none';
            }
        });
    }

    syncFullAddress(force = false) {
        const street = this.dom.streetInput?.value.trim() || '';
        const ward = this.dom.wardSelect?.value.trim() || '';
        const district = this.dom.districtSelect?.value.trim() || '';
        const city = this.dom.citySelect?.value.trim() || 'TP. Hồ Chí Minh';

        const parts = [];
        if (street) parts.push(street);
        if (ward) {
            const formattedWard = (ward.startsWith('Phường') || ward.startsWith('Xã') || ward.startsWith('Thị trấn'))
                ? ward
                : 'Phường ' + ward;
            parts.push(formattedWard);
        }
        if (district) parts.push(district);
        if (city) parts.push(city);

        let fullStr = parts.join(', ');
        if (!fullStr && this.dom.addressInput?.value.trim()) {
            fullStr = this.dom.addressInput.value.trim();
        }

        if (this.dom.addressInput && fullStr) {
            this.dom.addressInput.value = fullStr;
        }

        const hiddenSync = document.getElementById('addressHiddenSync');
        if (hiddenSync) hiddenSync.value = fullStr;

        if (this.dom.addressLivePreview) {
            if (fullStr) {
                this.dom.addressLivePreview.innerHTML = `
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                        <span class="text-dark fw-bold">${fullStr}</span>
                        <span class="badge bg-success-subtle text-success py-1 px-2 rounded-pill small fw-normal"><i class="bi bi-check2 me-1"></i>Đã chuẩn hóa</span>
                    </div>
                `;
            } else {
                this.dom.addressLivePreview.innerHTML = `<span class="text-muted fst-italic"><i class="bi bi-info-circle me-1"></i>Chưa có địa chỉ. Vui lòng chọn quận/huyện hoặc cắm ghim trên bản đồ...</span>`;
            }
        }
    }

    initMap() {
        const mapEl = document.getElementById(this.config.mapId);
        if (!mapEl || typeof L === 'undefined') return;

        // Giới hạn tọa độ luôn nằm trong lãnh thổ Việt Nam
        let initialLat = this.currentLat();
        let initialLng = this.currentLng();
        if (isNaN(initialLat) || isNaN(initialLng) || initialLat < 8.0 || initialLat > 24.0 || initialLng < 102.0 || initialLng > 112.0) {
            initialLat = 10.7721;
            initialLng = 106.6579;
            this.updateCoordsUI(initialLat, initialLng);
        }

        const vnBounds = L.latLngBounds(L.latLng(8.0, 102.0), L.latLng(24.0, 112.0));

        this.map = L.map(this.config.mapId, {
            center: [initialLat, initialLng],
            zoom: 16,
            minZoom: 6,
            maxBounds: vnBounds,
            maxBoundsViscosity: 0.8,
            zoomControl: false,
            attributionControl: false,
            doubleClickZoom: false,
            scrollWheelZoom: true
        });

        // Đặt nút zoom ở góc dưới bên phải để tránh bị che bởi thanh tìm kiếm
        L.control.zoom({ position: 'bottomright' }).addTo(this.map);

        // Lớp 1: Bản đồ đường phố Google Maps (Cực kỳ sắc nét, tiếng Việt 100%, CDN Google siêu nhanh tại VN)
        const streetLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: '0123',
            attribution: '&copy; Google Maps'
        });

        // Lớp 2: Ảnh vệ tinh thực tế Google Hybrid (Nhìn rõ nóc nhà, hẻm thực tế kèm tên đường)
        const satelliteLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: '0123',
            attribution: '&copy; Google Maps'
        });

        // Lớp 3: Bản đồ chi tiết OSM France
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', {
            maxZoom: 20,
            subdomains: 'abc',
            attribution: '&copy; OpenStreetMap France'
        });

        // Cơ chế tự động fallback sang OSM nếu một tile bị lỗi mạng
        streetLayer.on('tileerror', function(e) {
            if (e && e.tile && !e.tile._fallbackTried && e.coords) {
                e.tile._fallbackTried = true;
                e.tile.src = `https://a.tile.openstreetmap.fr/osmfr/${e.coords.z}/${e.coords.x}/${e.coords.y}.png`;
            }
        });

        // Mặc định nạp lớp đường phố Google
        streetLayer.addTo(this.map);

        // Bảng chuyển đổi chế độ xem bản đồ ở góc trên bên phải
        L.control.layers({
            '🗺️ Đường phố': streetLayer,
            '🛰️ Vệ tinh': satelliteLayer,
            '🚗 Chi tiết': osmLayer
        }, null, { position: 'topright' }).addTo(this.map);

        // CỜ ĐỎ ĐỊNH VỊ GIỐNG HỆT TRANG TÌM PHÒNG (User Flag Marker - Chân neo chuẩn 100% không bị trôi khi zoom)
        const flagIcon = L.divIcon({
            className: 'user-flag-marker-wrapper',
            html: `
                <div class="user-flag-marker" style="display:flex;flex-direction:column;align-items:center;cursor:grab;width:120px;" title="Kéo cờ hoặc bấm bản đồ để chọn đúng vị trí cửa nhà">
                    <div style="font-size:32px;line-height:1;filter:drop-shadow(0 2px 5px rgba(0,0,0,0.35));">🚩</div>
                    <div style="background:#dc2626;color:#fff;font-size:0.75rem;font-weight:700;padding:2px 8px;border-radius:10px;white-space:nowrap;border:1.5px solid #fff;box-shadow:0 3px 8px rgba(0,0,0,0.25);margin-top:-2px">Vị trí phòng trọ</div>
                    <div style="width:2px;height:4px;background:#dc2626;margin:0 auto;"></div>
                    <div style="width:6px;height:6px;background:#dc2626;border-radius:50%;border:1.5px solid #fff;margin:0 auto;box-shadow:0 1px 3px rgba(0,0,0,0.4)"></div>
                </div>
            `,
            iconSize: [120, 66],
            iconAnchor: [60, 66]
        });

        this.marker = L.marker([initialLat, initialLng], {
            icon: flagIcon,
            draggable: true,
            zIndexOffset: 8000
        }).addTo(this.map);

        // Vòng tròn bán kính 200m xanh ngọc quanh phòng trọ giống trang Tìm phòng
        this.roomCircle = L.circle([initialLat, initialLng], {
            radius: 200,
            color: '#159a9c',
            fillColor: '#159a9c',
            fillOpacity: 0.14,
            weight: 2,
            dashArray: '5, 6'
        }).addTo(this.map);

        this.marker.bindPopup('<strong>🚩 Vị trí phòng trọ</strong><br><small class="text-muted">Kéo thả cờ để tinh chỉnh đến đúng cửa nhà</small>');

        // Lắng nghe khi kéo thả cờ
        this.marker.on('drag', (e) => {
            if (this.roomCircle) this.roomCircle.setLatLng(e.latlng);
            if (this.approxCircle) this.approxCircle.setLatLng(e.latlng);
        });

        this.marker.on('dragend', (e) => {
            const pos = e.target.getLatLng();
            this.updateCoordsUI(pos.lat, pos.lng);
            this.reverseGeocode(pos.lat, pos.lng, true);
            this.updateNearbyLandmarks(pos.lat, pos.lng);
            this.updatePrivacyCircle();
        });

        // Lắng nghe khi bấm vào bản đồ (Debounce chống nhảy vị trí khi double-click)
        let mapClickTimer = null;
        this.map.on('click', (e) => {
            clearTimeout(mapClickTimer);
            mapClickTimer = setTimeout(() => {
                this.marker.setLatLng(e.latlng);
                if (this.roomCircle) this.roomCircle.setLatLng(e.latlng);
                if (this.approxCircle) this.approxCircle.setLatLng(e.latlng);
                this.updateCoordsUI(e.latlng.lat, e.latlng.lng);
                this.reverseGeocode(e.latlng.lat, e.latlng.lng, true);
                this.updateNearbyLandmarks(e.latlng.lat, e.latlng.lng);
                this.updatePrivacyCircle();
            }, 250);
        });

        // Double click chỉ phóng to bản đồ, tuyệt đối không di chuyển vị trí ghim
        this.map.on('dblclick', () => {
            clearTimeout(mapClickTimer);
            this.map.zoomIn();
        });

        this.updateCoordsUI(initialLat, initialLng);
        this.updatePrivacyCircle();

        // FIX LỖI TILE MAP XÁM / TRẮNG: Invalidate size nhiều lần sau render
        setTimeout(() => this.map.invalidateSize(), 100);
        setTimeout(() => this.map.invalidateSize(), 400);
        setTimeout(() => this.map.invalidateSize(), 1000);
        setTimeout(() => this.map.invalidateSize(), 2000);
        window.addEventListener('resize', () => this.map && this.map.invalidateSize());
        window.addEventListener('focus', () => this.map && this.map.invalidateSize());
    }

    updatePrivacyCircle() {
        if (!this.map || !this.marker) return;
        const isApprox = document.querySelector('input[name="location_privacy"]:checked')?.value === 'approximate';
        const latLng = this.marker.getLatLng();

        if (isApprox) {
            if (!this.approxCircle) {
                this.approxCircle = L.circle(latLng, {
                    radius: 250,
                    color: '#2563eb',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.2,
                    weight: 1.5,
                    dashArray: '5, 5'
                }).addTo(this.map);
            } else {
                this.approxCircle.setLatLng(latLng);
            }
        } else {
            if (this.approxCircle) {
                this.map.removeLayer(this.approxCircle);
                this.approxCircle = null;
            }
        }
    }

    updateCoordsUI(lat, lng) {
        const fixedLat = Number(lat).toFixed(6);
        const fixedLng = Number(lng).toFixed(6);
        if (this.dom.latInput) this.dom.latInput.value = fixedLat;
        if (this.dom.lngInput) this.dom.lngInput.value = fixedLng;
        if (this.dom.preview) this.dom.preview.textContent = `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
    }

    setMapCoords(lat, lng, zoom = 16) {
        let numLat = parseFloat(lat);
        let numLng = parseFloat(lng);
        // Giới hạn tọa độ luôn nằm trong lãnh thổ Việt Nam, tránh trôi ra biển hoặc lục địa khác
        if (isNaN(numLat) || isNaN(numLng) || numLat < 8.0 || numLat > 24.0 || numLng < 102.0 || numLng > 112.0) {
            numLat = 10.7721;
            numLng = 106.6579;
        }
        this.updateCoordsUI(numLat, numLng);
        if (this.map && this.marker) {
            this.map.invalidateSize();
            this.marker.setLatLng([numLat, numLng]);
            if (this.roomCircle) this.roomCircle.setLatLng([numLat, numLng]);
            if (this.approxCircle) this.approxCircle.setLatLng([numLat, numLng]);
            this.map.flyTo([numLat, numLng], zoom, { duration: 0.8 });
            this.updateNearbyLandmarks(numLat, numLng);
            this.updatePrivacyCircle();
        }
    }

    handleManualCoordsChange() {
        const lat = parseFloat(this.dom.latInput?.value);
        const lng = parseFloat(this.dom.lngInput?.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            this.setMapCoords(lat, lng);
            this.reverseGeocode(lat, lng, false);
        }
    }

    // Tìm quận gần nhất theo tọa độ
    getClosestDistrict(lat, lng, city = 'TP. Hồ Chí Minh') {
        const cityData = VIETNAM_ADMIN_DATA[city];
        if (!cityData || !cityData.districts) return null;
        let closest = null;
        let minDist = Infinity;
        Object.keys(cityData.districts).forEach(dist => {
            const coords = cityData.districts[dist].coords;
            if (coords) {
                const d = Math.hypot(lat - coords[0], lng - coords[1]);
                if (d < minDist) {
                    minDist = d;
                    closest = dist;
                }
            }
        });
        return closest;
    }

    // Khớp quận chính xác từ chuỗi tên
    matchDistrict(districtName) {
        if (!districtName || !this.dom.districtSelect) return false;
        const clean = districtName.toLowerCase().replace(/^(quận|huyện|thành phố|tp\.)\s*/i, '').trim();
        for (let i = 0; i < this.dom.districtSelect.options.length; i++) {
            const optVal = this.dom.districtSelect.options[i].value;
            if (!optVal) continue;
            const optClean = optVal.toLowerCase().replace(/^(quận|huyện|thành phố|tp\.)\s*/i, '').trim();
            if (optVal.toLowerCase() === districtName.toLowerCase() || 
                optClean === clean ||
                optVal.toLowerCase().includes(districtName.toLowerCase()) || 
                districtName.toLowerCase().includes(optVal.toLowerCase()) ||
                optClean.includes(clean) || clean.includes(optClean)) {
                this.dom.districtSelect.selectedIndex = i;
                return true;
            }
        }
        return false;
    }

    // Khớp phường/xã chính xác từ chuỗi tên
    matchWard(wardName) {
        if (!wardName || !this.dom.wardSelect) return false;
        const clean = wardName.toLowerCase().replace(/^(phường|xã|thị trấn|p\.)\s*/i, '').trim();
        for (let i = 0; i < this.dom.wardSelect.options.length; i++) {
            const optVal = this.dom.wardSelect.options[i].value;
            if (!optVal) continue;
            const optClean = optVal.toLowerCase().replace(/^(phường|xã|thị trấn|p\.)\s*/i, '').trim();
            if (optVal.toLowerCase() === wardName.toLowerCase() || 
                optClean === clean || 
                optVal.toLowerCase().includes(wardName.toLowerCase()) ||
                wardName.toLowerCase().includes(optVal.toLowerCase()) ||
                optClean.includes(clean) || clean.includes(optClean)) {
                this.dom.wardSelect.selectedIndex = i;
                return true;
            }
        }
        return false;
    }

    // Cập nhật giao diện làm nổi bật thẻ quyền riêng tư được chọn
    updatePrivacyCardsHighlight() {
        document.querySelectorAll('.privacy-option-card').forEach(card => {
            const input = card.querySelector('input[type="radio"]');
            if (input && input.checked) {
                card.style.borderColor = '#159a9c';
                card.style.backgroundColor = '#f0fdfa';
                card.style.boxShadow = '0 0 0 1px #159a9c';
            } else {
                card.style.borderColor = '#e2e8f0';
                card.style.backgroundColor = '#f8fafc';
                card.style.boxShadow = 'none';
            }
        });
    }

    // Tra cứu ngược từ Tọa độ ra Tên đường / Địa chỉ (Reverse Geocode)
    async reverseGeocode(lat, lng, suggestStreetFill = true) {
        if (this.dom.reverseNotice) {
            this.dom.reverseNotice.innerHTML = '<span class="text-primary"><span class="spinner-border spinner-border-sm me-1"></span>Đang phân tích địa chỉ tại vị trí ghim...</span>';
        }

        try {
            const res = await fetch(`/api/reverse-geocode?lat=${lat}&lng=${lng}`);
            const data = await res.json();
            if (data && data.success) {
                const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';

                // 1. Đồng bộ Quận / Huyện
                let targetDistrict = data.district;
                if (!targetDistrict || !this.matchDistrict(targetDistrict)) {
                    targetDistrict = this.getClosestDistrict(lat, lng, city);
                    if (targetDistrict) {
                        this.matchDistrict(targetDistrict);
                    }
                }

                // 2. Nạp Phường / Xã và chọn
                const currentDistrict = this.dom.districtSelect?.value;
                if (currentDistrict) {
                    this.populateWards(city, currentDistrict, data.ward);
                    if (data.ward) {
                        this.matchWard(data.ward);
                    }
                }

                // 3. Đồng bộ Tên đường / Số nhà
                if (data.road) {
                    if (suggestStreetFill || !this.dom.streetInput?.value) {
                        this.dom.streetInput.value = data.road;
                    }
                }

                // 4. Đồng bộ Address Live Preview
                this.syncFullAddress();

                const displayName = data.display_name || data.road || `Tọa độ: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                if (this.dom.reverseNotice) {
                    this.dom.reverseNotice.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Đã ghim: <strong>${displayName}</strong></span>`;
                }
            } else {
                if (this.dom.reverseNotice) {
                    this.dom.reverseNotice.innerHTML = `<span class="text-muted"><i class="bi bi-geo-alt me-1"></i>Tọa độ ghim: ${lat.toFixed(5)}, ${lng.toFixed(5)}</span>`;
                }
            }
        } catch (err) {
            if (this.dom.reverseNotice) {
                this.dom.reverseNotice.innerHTML = `<span class="text-muted"><i class="bi bi-geo-alt me-1"></i>Tọa độ ghim: ${lat.toFixed(5)}, ${lng.toFixed(5)}</span>`;
            }
        }
    }

    // Places Autocomplete khi người dùng gõ Số nhà / Tên đường
    handleStreetAutocomplete(query) {
        clearTimeout(this.debounceTimer);
        const listEl = this.dom.autocompleteList;
        if (!listEl) return;

        const q = query.trim();
        if (q.length < 2) {
            listEl.style.display = 'none';
            return;
        }

        this.debounceTimer = setTimeout(async () => {
            const district = this.dom.districtSelect?.value || '';
            const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
            const searchQuery = district ? `${q}, ${district}, ${city}` : `${q}, ${city}`;

            try {
                const res = await fetch(`/api/geocode?q=${encodeURIComponent(searchQuery)}`);
                const data = await res.json();

                if (Array.isArray(data) && data.length > 0) {
                    listEl.innerHTML = '';
                    data.forEach(item => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'dropdown-item d-flex align-items-center gap-2 py-2 text-wrap';
                        btn.innerHTML = `
                            <span class="fs-6 text-primary">${item.icon || '📍'}</span>
                            <div class="small">
                                <strong class="d-block text-dark">${item.name}</strong>
                                <span class="text-muted" style="font-size:0.75rem">${item.lat.toFixed(5)}, ${item.lng.toFixed(5)}</span>
                            </div>
                        `;
                        btn.addEventListener('click', () => {
                            const streetPart = item.name.split(',')[0].trim();
                            this.dom.streetInput.value = streetPart;
                            this.setMapCoords(item.lat, item.lng, 17);

                            const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
                            if (!this.matchDistrictFromText(item.name)) {
                                const closestDist = this.getClosestDistrict(item.lat, item.lng, city);
                                if (closestDist) {
                                    this.matchDistrict(closestDist);
                                    this.populateWards(city, closestDist);
                                }
                            }
                            this.syncFullAddress();
                            listEl.style.display = 'none';
                            this.reverseGeocode(item.lat, item.lng, false);
                        });
                        listEl.appendChild(btn);
                    });
                    listEl.style.display = 'block';
                } else {
                    listEl.style.display = 'none';
                }
            } catch (err) {
                listEl.style.display = 'none';
            }
        }, 300);
    }

    // Tìm kiếm nhanh trên khung Search Bar đè lên bản đồ
    handleOverlaySearch(query, executeFirst = false) {
        clearTimeout(this.debounceTimer);
        const resultsEl = this.dom.overlayResults;
        if (!resultsEl) return;

        const q = query.trim();
        if (q.length < 2) {
            resultsEl.style.display = 'none';
            return;
        }

        this.debounceTimer = setTimeout(async () => {
            try {
                const res = await fetch(`/api/geocode?q=${encodeURIComponent(q)}`);
                const data = await res.json();

                if (Array.isArray(data) && data.length > 0) {
                    if (executeFirst) {
                        const top = data[0];
                        this.setMapCoords(top.lat, top.lng, 17);
                        this.matchDistrictFromText(top.name);
                        this.reverseGeocode(top.lat, top.lng, false);
                        resultsEl.style.display = 'none';
                        return;
                    }

                    resultsEl.innerHTML = '';
                    data.forEach(item => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'dropdown-item d-flex align-items-center gap-2 py-2 text-wrap';
                        btn.innerHTML = `
                            <span>${item.icon || '📍'}</span>
                            <div class="small">
                                <strong class="d-block">${item.name}</strong>
                            </div>
                        `;
                        btn.addEventListener('click', () => {
                            this.setMapCoords(item.lat, item.lng, 17);
                            this.matchDistrictFromText(item.name);
                            this.reverseGeocode(item.lat, item.lng, false);
                            resultsEl.style.display = 'none';
                            if (this.dom.overlaySearch) {
                                this.dom.overlaySearch.value = item.name.split(',')[0];
                            }
                        });
                        resultsEl.appendChild(btn);
                    });
                    resultsEl.style.display = 'block';
                } else {
                    resultsEl.style.display = 'none';
                }
            } catch (err) {
                resultsEl.style.display = 'none';
            }
        }, 300);
    }

    // Tự động khớp dropdown Quận từ tên địa chỉ gợi ý
    matchDistrictFromText(text) {
        if (!text || !this.dom.districtSelect) return false;
        const textLower = text.toLowerCase();
        for (let i = 0; i < this.dom.districtSelect.options.length; i++) {
            const optVal = this.dom.districtSelect.options[i].value;
            if (optVal && textLower.includes(optVal.toLowerCase())) {
                this.dom.districtSelect.selectedIndex = i;
                const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
                this.populateWards(city, optVal);
                return true;
            }
        }
        return false;
    }

    // Tìm tọa độ khi bấm nút "Định vị" bên cạnh ô số nhà
    async geocodeStreetAddress() {
        const street = this.dom.streetInput?.value.trim();
        const fullAddr = this.dom.addressInput?.value.trim();
        const q = street || fullAddr;

        if (!q) {
            alert('Vui lòng nhập số nhà hoặc tên đường trước khi định vị.');
            this.dom.streetInput?.focus();
            return;
        }

        const btn = this.dom.btnGeocodeStreet;
        if (btn) btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {
            const district = this.dom.districtSelect?.value || '';
            const city = this.dom.citySelect?.value || 'TP. Hồ Chí Minh';
            const query = `${q}, ${district}, ${city}`;

            const res = await fetch(`/api/geocode?q=${encodeURIComponent(query)}`);
            const data = await res.json();
            if (Array.isArray(data) && data.length > 0) {
                const found = data[0];
                this.setMapCoords(found.lat, found.lng, 17);
                this.matchDistrictFromText(found.name);
                this.reverseGeocode(found.lat, found.lng, false);
            } else {
                alert('Không tìm thấy tọa độ chính xác của địa chỉ này. Bạn hãy bấm hoặc kéo thả ghim đỏ trực tiếp trên bản đồ nhé!');
            }
        } catch (err) {
            console.error('Geocode error:', err);
        } finally {
            if (btn) btn.innerHTML = '<i class="bi bi-search me-1"></i>Định vị';
        }
    }

    // Định vị GPS vị trí hiện tại của thiết bị
    getMyCurrentLocation() {
        const btn = this.dom.btnMyPos;
        if (btn) {
            btn.classList.add('loading');
            btn.innerHTML = '<i class="bi bi-arrow-repeat"></i><span>Đang lấy vị trí...</span>';
        }

        let finished = false;
        const handleSuccess = (lat, lng, label = 'Vị trí hiện tại của bạn') => {
            if (finished) return;
            finished = true;
            this.setMapCoords(lat, lng, 17);
            this.reverseGeocode(lat, lng, true);
            if (btn) {
                btn.classList.remove('loading');
                btn.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i><span>Đã lấy vị trí!</span>';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bi bi-crosshair"></i><span>Vị trí hiện tại của tôi</span>';
                }, 3000);
            }
        };

        // =================================================================================
        // [DEMO THUYẾT TRÌNH]: Tọa độ cố định mô phỏng GPS chuẩn xác (10.775343, 106.634397)
        // 👉 SAU KHI THUYẾT TRÌNH XONG: Đổi IS_DEMO_MODE = false (hoặc xóa khối này) để về GPS thật!
        // =================================================================================
        const IS_DEMO_MODE = true; 
        if (IS_DEMO_MODE) {
            setTimeout(() => {
                handleSuccess(10.775343427227995, 106.63439748699234, 'Vị trí của bạn');
            }, 800);
            return;
        }
        // =================================================================================

        const handleFallback = async () => {
            if (finished) return;
            try {
                const res = await fetch('/api/location/current');
                const data = await res.json();
                if (data && data.lat && data.lng) {
                    handleSuccess(data.lat, data.lng, data.city || 'Vị trí mạng');
                    return;
                }
            } catch (e) {}

            if (!finished) {
                finished = true;
                alert('Không thể xác định vị trí tự động. Bạn hãy gõ tìm kiếm hoặc bấm trực tiếp trên bản đồ nhé!');
                if (btn) {
                    btn.classList.remove('loading');
                    btn.innerHTML = '<i class="bi bi-crosshair"></i><span>Vị trí hiện tại của tôi</span>';
                }
            }
        };

        // Fallback sau 2.5 giây nếu geolocation trình duyệt treo
        const fallbackTimer = setTimeout(() => {
            if (!finished) handleFallback();
        }, 2500);

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    clearTimeout(fallbackTimer);
                    handleSuccess(pos.coords.latitude, pos.coords.longitude);
                },
                () => {
                    clearTimeout(fallbackTimer);
                    handleFallback();
                },
                { enableHighAccuracy: true, timeout: 3500, maximumAge: 30000 }
            );
        } else {
            clearTimeout(fallbackTimer);
            handleFallback();
        }
    }

    // Tự động tính khoảng cách tới các trường ĐH & Landmark lân cận
    updateNearbyLandmarks(lat, lng) {
        if (!this.dom.landmarksBox || !lat || !lng) return;

        const list = LANDMARKS_DATA.map(lm => {
            const d = this.calculateHaversineKm(lat, lng, lm.lat, lm.lng);
            return {
                name: lm.name,
                dist: d,
                label: d < 1 ? Math.round(d * 1000) + 'm' : d.toFixed(1) + ' km'
            };
        }).sort((a, b) => a.dist - b.dist).slice(0, 4);

        if (list.length === 0) {
            this.dom.landmarksBox.innerHTML = '<span class="text-muted">Chưa có dữ liệu tiện ích gần đây</span>';
            return;
        }

        this.dom.landmarksBox.innerHTML = list.map(item => `
            <span class="badge bg-light text-dark border px-2 py-1 rounded-pill fw-normal">
                📍 <strong>${item.name}</strong>: <span class="text-primary fw-semibold">${item.label}</span>
            </span>
        `).join('');
    }

    calculateHaversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }
}

// Hàm global hỗ trợ dán tọa độ Google Maps
function pasteCoordinatesPrompt() {
    const input = prompt('Dán cặp tọa độ đã sao chép từ Google Maps vào đây (Ví dụ: 10.774513, 106.586317):');
    if (input && window.addressPickerInstance) {
        const matches = input.match(/[-+]?[0-9]*\.?[0-9]+/g);
        if (matches && matches.length >= 2) {
            const lat = parseFloat(matches[0]);
            const lng = parseFloat(matches[1]);
            if (!isNaN(lat) && !isNaN(lng)) {
                window.addressPickerInstance.setMapCoords(lat, lng, 17);
                window.addressPickerInstance.reverseGeocode(lat, lng, false);
            }
        } else {
            alert('Định dạng tọa độ không hợp lệ. Ví dụ đúng: 10.7745, 106.5863');
        }
    }
}

function setMapCoords(lat, lng) {
    if (window.addressPickerInstance) {
        window.addressPickerInstance.setMapCoords(lat, lng, 16);
        window.addressPickerInstance.reverseGeocode(lat, lng, false);
    }
}

window.VietnamAddressPicker = VietnamAddressPicker;
