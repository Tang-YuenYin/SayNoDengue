WIE2002 OPEN SOURCE PROGRAMMING: APPLICATIONS AND TECHNOLOGY 
Assignment 1
Tang Yuen Yin
22004775
PROFESOR MADYA DR. KASTURI DEWI A/P VARATHAN

Important/Current Issue: Dengue Fever

Website: SayNo Dengue
Nav bar: User can navigate to each module with the nav links above.The nav bar will become a hamburger icon if the screen size is medium or smaller.
Footer: It shows the information of thei project, like who is the creator, what language is used and the reference used.

6 Modules:
1) About Dengue
 - In this page we include features or contents such as:
    - Tracking who finished the course by adding the count to a csv file
    - Read about the definition of Dengue [paragraph + picture]
    - Read about the history of Dengue [Timeline created with pop over buttons]
    - Read about transmission mode [Accordiance+Bullet point]
    - Read about the dengue virus (table form)
    - Read about lifecycle of the Aedes mosquito[paragraph + picture + video]
    - Interactive table of content to show users where they are.
2) Symptoms & Diagnosis
 - In this page,we include features or contents such as:
    - Tracking who finished the course by adding the count to a csv file
    - Read about the common and severe dengue symptoms [Card + picture]
    - Read about how diagnosis is done [Card + bullet point + picture]
    - Interactive table of content to show users where they are.
3) Treatment & Care
 - In this page,we include features or contents such as:
    - Tracking who finished the course by adding the count to a csv file
    - Read about what to do if infected [Table]
    - Read about Home remedies vs Hospital care [Card + bullet point + picture]
    - Read about warning signs for immmediate medical care [bullet point]
    - Read about the emergency contact in Malaysia [table] 
    - Interactive table of content to show users where they are.
4) Prevention & Control
 - In this page,we include features or contents such as:
    - Tracking who finished the course by adding the count to a csv file
    - Read about prevention tips [bullet point]
    - Read about how to prevent mosquito [Card  + picture]
    - Read about warning signs for immmediate medical care [bullet point]
    - Read about controlling mosquito breeding ground [picture + card] 
    - Read about Community involvement tips[table ]
    - Interactive table of content to show users where they are.
5) Spot Aedes Quiz based Game
 - Story based Game. There is a story line and user need to help Aedes Warrior in saving the Aedes King infected house.
 - Users can view who have completed the test correctly. 
 - Users will need to answer the question based on the image provided. 
 - Users will need to look for clue such as Aedes Larvea to determien what is the Aedes larvea breeding and what should be done
 - User who completed and have all quiz correct will be given a badge.User who have one wrong will need to try again
6) Report Dengue Case
 - User can see the total number of cases reported retrieved from the caseCount file
 - User can also see the top 3 cities with the most dengue cases reported in the Website
 - User can also lodge a report by keying in date and the city.

Pages there are:
1) Home (home.php)
2) About Dengue (about.php)
3) Symptoms & Diagnosis(symptom.php)
4) Treatment & Care(treatment.php)
5) Prevention & COntrol (prevention.php)
6) Spot Aedes (game.php)

Files there are:
badgeHolderCount.txt = to store number of badge holders for each module. (badge,count)
caseCount.txt = to store the number of dengue cases reported for each city and the total(city,count)
caseREported.txt= to store the report lodeges in the Repoprt Dengue Case modulw.(date,city)

How to run the code:
With visual studio code 
- Download the php server,live server, php and php profiller extension
- Right click on any php file in the source code [home.php for the main page] and click on PHP Server: Serve Project

Folder and file there are:
- resources [All files and image are here]
    - img [put image]
    - file [file that act as a storage]
- src [All php scripts and html scripts are here]
    - home.php [Home page]
    - about.php [About Dengue page]
    - symptoms.php [Symptoms & Diagnosis page]
    - trearment.php[Treatment & Care page]
    - prevention.ph [Prevention & Control page]
    - game.php [Spot Aeedes page]
    - navbar.php [The navigation bar  and header: This file is called in every file as it is a repetitive code]
    - footer.php [The footer and general script for th page: This file is called in every file as it is a repetitive code]
    - fetchandgetdata.php [This scrippt to fetch data from the files: It is fetch data about how many visitors have completed the page, finished the agme, reported dengue case]

Information Page:
- About Dengue page
- Symptoms & Diagnosis page
- Treatment & Care page
- Prevention & Control page