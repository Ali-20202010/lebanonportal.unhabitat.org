function ShowSector(ID)
  {    
	jQuery('#Context').hide();
	jQuery('#Governance').hide();
	jQuery('#Population').hide();
    jQuery('#Safety').hide();
    jQuery('#Health').hide();
    jQuery('#Education').hide();
	jQuery('#ChildProtection').hide();
    jQuery('#Youth').hide();
    jQuery('#Economy').hide();
    jQuery('#Buildings').hide();
    jQuery('#Water').hide();
    jQuery('#Electricity').hide();
    jQuery('#Access').hide();
	
	
	
	if (ID == 'Context') SectorID = 1;
	if (ID == 'Governance') SectorID = 2;
	if (ID == 'Population') SectorID = 3;
    if (ID == 'Safety') SectorID = 4;
    if (ID == 'Health') SectorID = 5;
    if (ID == 'Education') SectorID = 6;
	if (ID == 'ChildProtection') SectorID = 7;
    if (ID == 'Youth') SectorID = 8;
    if (ID == 'Economy') SectorID = 9;
    if (ID == 'Buildings') SectorID = 10;
    if (ID == 'Water') SectorID = 11;
    if (ID == 'Electricity') SectorID = 12;
    if (ID == 'Access') SectorID = 13;
	
	for(g = 1; g <= 7; g++)
	{
		jQuery('#' + SectorID + '_' + g).html(GoveNighSector (SectorID, g));
	
	}
	
	jQuery('#' + ID).show();
  }
 
 jQuery( document ).ready(function() {
	
  	jQuery('#ScrollTitle').hide();
  
	jQuery('#Context').hide();
	jQuery('#Governance').hide();
	jQuery('#Population').hide();
    jQuery('#Safety').hide();
    jQuery('#Health').hide();
    jQuery('#Education').hide();
	jQuery('#ChildProtection').hide();
    jQuery('#Youth').hide();
    jQuery('#Economy').hide();
    jQuery('#Buildings').hide();
    jQuery('#Water').hide();
    jQuery('#Electricity').hide();
    jQuery('#Access').hide();
  
	ShowSector('Context');
  
  
  
  var position = jQuery(window).scrollTop(); 

  // should start at 0
  
  jQuery(window).scroll(function() {
      var scroll = jQuery(window).scrollTop();
      if(scroll > position) {
          jQuery('#ScrollTitle').fadeIn(2000);
      } else {
           if (scroll <= 300) jQuery('#ScrollTitle').fadeOut(100);
      }
      position = scroll;
  });
  
});
 
  
  


var Nighbourhood = [];
//Mount Lebanon
	Nighbourhood[1] = {Title: 'Barja El-Qadimeh', ImgLink: 'assets/images/Mount Lebanon/Barja El-Qadimeh.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[2] = {Title: 'Hayy El-Kharoubeh', ImgLink: 'assets/images/Mount Lebanon/Hayy El-Kharoubeh.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[3] = {Title: 'Keteremaya El-Qadimeh', ImgLink: 'assets/images/Mount Lebanon/Keteremaya El-Qadimeh.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[4] = {Title: 'Maraash', ImgLink: 'assets/images/Mount Lebanon/Maraash.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[5] = {Title: 'Naameh', ImgLink: 'assets/images/Mount Lebanon/Naameh.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[6] = {Title: 'Nabaa', ImgLink: 'assets/images/Mount Lebanon/Nabaa.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=beae08d64d804ae3b4394a4568c51cde', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[7] = {Title: 'Sibline', ImgLink: 'assets/images/Mount Lebanon/Sibline.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
//North	
	Nighbourhood[8] = {Title: 'El-Qobbeh', ImgLink: 'assets/images/North/El-Qobbeh.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapJournal/index.html?appid=e9db3d7270734739ac56a2dbc33e845b', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[9] = {Title: 'Haddadine', ImgLink: 'assets/images/North/Haddadine.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=4aa41c285769425fa457500b1cf4b89d', ActiveSector: '1,3,4,5,6,7,8,9,10,11,12',  DeActiveSector: '2,13'};
	Nighbourhood[10] = {Title: 'Hayy El-Arab', ImgLink: 'assets/images/North/Hayy El-Arab.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=2f1b25ba71e34783812fc9f19b1c04c0', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[11] = {Title: 'Hayy El-Blat', ImgLink: 'assets/images/North/Hayy El-Blat.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[12] = {Title: 'Jabal Mohsen', ImgLink: 'assets/images/North/Jabal Mohsen.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapJournal/index.html?appid=d4fa768dae6d4715ab2734c0d572e16f', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[13] = {Title: 'Tabbaneh', ImgLink: 'assets/images/North/Tabbaneh.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapJournal/index.html?appid=9869234fd234425abfce014aab389335', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
//Baalbek Hermel
	Nighbourhood[14] = {Title: 'El-Soleh Sahet El-Naser', ImgLink: 'assets/images/Baalbek Hermel/El-Soleh Sahet El-Naser.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[15] = {Title: 'Mogher El-Taheen', ImgLink: 'assets/images/Baalbek Hermel/Mogher El-Taheen.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=dee45042844f4d63b0020449f85ac04f', ActiveSector: '1,3,6,13',  DeActiveSector: '2,4,5,7,8,9,10,11,12'};
	Nighbourhood[16] = {Title: 'Shoaab', ImgLink: 'assets/images/Baalbek Hermel/Shoaab.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
//Beirut	
	Nighbourhood[17] = {Title: 'Daouk-Ghawash', ImgLink: 'assets/images/Beirut/Daouk-Ghawash.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[18] = {Title: 'Hayy Tamlis', ImgLink: 'assets/images/Beirut/Hayy Tamlis.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[19] = {Title: 'Karm El-Zeytoun', ImgLink: 'assets/images/Beirut/Karm El-Zeytoun.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[20] = {Title: 'Sabra', ImgLink: 'assets/images/Beirut/Sabra.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=0ed602c1e30a4b4c81957bbed75f894b', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
//Akkar	
	Nighbourhood[21] = {Title: 'Hayy El-Qalaa', ImgLink: 'assets/images/Akkar/Hayy El-Qalaa.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
//Bekaa	
	Nighbourhood[22] = {Title: 'Haoush El-Oumara', ImgLink: 'assets/images/Bekaa/Haoush El-Oumara.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=675c9da00d5140e6b934758d5de494d3', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[23] = {Title: 'Hayy El-Marj', ImgLink: 'assets/images/Bekaa/Hayy El-Marj.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[24] = {Title: 'Hayy El-Souk', ImgLink: 'assets/images/Bekaa/Hayy El-Souk.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
	Nighbourhood[25] = {Title: 'Taalabayah El-Fawaa', ImgLink: 'assets/images/Bekaa/Taalabayah El-Fawaa.png', ProfileLink: 'www.yahoo.com', ActiveSector: '0',  DeActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13'};
//South	
	Nighbourhood[26] = {Title: 'Maachouk', ImgLink: 'assets/images/South/Maachouk.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapSeries/index.html?appid=af558c1ca0504b6a885ad02804400442', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	Nighbourhood[27] = {Title: 'Old Saida', ImgLink: 'assets/images/South/Old Saida.png', ProfileLink: 'https://un-habitat.maps.arcgis.com/apps/MapJournal/index.html?appid=8109f527409243ad8f80c440f28c3c1c', ActiveSector: '1,2,3,4,5,6,7,8,9,10,11,12,13',  DeActiveSector: '0'};
	

var Governorates = [];
	Governorates[1] = {Title: 'Mount Lebanon', Nighbourhoods: '1,2,3,4,5,6,7'};
	Governorates[2] = {Title: 'North', Nighbourhoods: '8,9,10,11,12,13'};
	Governorates[3] = {Title: 'Baalbek Hermel', Nighbourhoods: '14,15,16'};
	Governorates[4] = {Title: 'Beirut', Nighbourhoods: '17,18,19,20'};
	Governorates[5] = {Title: 'Akkar', Nighbourhoods: '21'};
	Governorates[6] = {Title: 'Bekaa', Nighbourhoods: '22,23,24,25'};
	Governorates[7] = {Title: 'South', Nighbourhoods: '26,27'};

	
var Sectors = [];
	Sectors[1] = {Title: 'Context'};
	Sectors[2] = {Title: 'Governance'};
	Sectors[3] = {Title: 'Population'};
	Sectors[4] = {Title: 'Safety & Security'};
	Sectors[5] = {Title: 'Health'};
	Sectors[6] = {Title: 'Education'};
	Sectors[7] = {Title: 'Child Protection'};
	Sectors[8] = {Title: 'Youth'};
	Sectors[9] = {Title: 'Local Economy & Livelihoods'};
	Sectors[10] = {Title: 'Buildings'};
	Sectors[11] = {Title: 'Water, Sanitation & Hygiene (WASH)'};
	Sectors[12] = {Title: 'Electricity'};
	Sectors[13] = {Title: 'Access & Open Spaces'};


function GoveNighSector (Sector, Governorate)
{
	if ((Sectors[Sector] != undefined) && (Governorates[Governorate] != undefined))
	{
		GovsImgs = '';
		NighbourhoodsArr = Governorates[Governorate]['Nighbourhoods'].split(',');
		
		for (n = 0; n <= NighbourhoodsArr.length - 1; n++)
		{
			SectorsArr = Nighbourhood[NighbourhoodsArr[n]]['ActiveSector'].split(',');
			for (s = 0; s <= SectorsArr.length - 1; s++){
				if (SectorsArr[s] == Sector){
					//console.log(Nighbourhood[NighbourhoodsArr[n]]['Title']);
					GovsImgs += '<a target="_blank" href="' + Nighbourhood[NighbourhoodsArr[n]]['ProfileLink'] + '">';
					GovsImgs += '<img alt="' + Nighbourhood[NighbourhoodsArr[n]]['Title'] + '" class="thumb" src="' + Nighbourhood[NighbourhoodsArr[n]]['ImgLink'] + '" /></a>'
				}			
			}
		}

		for (n = 0; n <= NighbourhoodsArr.length - 1; n++)
		{
			SectorsArr = Nighbourhood[NighbourhoodsArr[n]]['DeActiveSector'].split(',');
			for (s = 0; s <= SectorsArr.length - 1; s++){
				if (SectorsArr[s] == Sector){
					//console.log(Nighbourhood[NighbourhoodsArr[n]]['Title']);	
					GovsImgs += '<a style="opacity:0.3;">';
					GovsImgs += '<img alt="' + Nighbourhood[NighbourhoodsArr[n]]['Title'] + '" class="thumb" src="' + Nighbourhood[NighbourhoodsArr[n]]['ImgLink'] + '" /></a>'
				}			
			}
		}
		
		return GovsImgs;
	}

}