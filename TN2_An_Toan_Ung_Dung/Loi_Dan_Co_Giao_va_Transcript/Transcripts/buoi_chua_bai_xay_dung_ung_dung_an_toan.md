# Transcript tự động: Chữa bài tập Xây dựng ứng dụng an toàn (04/12/2026)

- Video dài 225 phút; phần âm thanh có nội dung nằm trong khoảng 70 phút đầu, phần sau gần như im lặng.
- Nhận dạng bằng faster-whisper small, chia các đoạn 5 phút; có thể sai từ, mất câu hoặc sai mốc thời gian. Cần đối chiếu video, nhất là thuật ngữ và các số.

**[00:01 - 00:11]** Phần 4 là bạn 3 điểm. Thì tôi sẽ chi chữa chi tiết cho các bạn ở bài đầu tiên.

**[00:11 - 00:18]** Sẽ hướng dẫn chi tiết ở một bài đầu tiên, sau đó các bài tiếp theo thì các bạn sẽ...

**[00:18 - 00:24]** Cái cách hướng dẫn của tôi nó sẽ gọi là gì? Rút loạn dần đi.

**[00:24 - 00:32]** Những cái gì mà bài trước đã có rồi tôi đã nhắc đi nhắc lại rồi thì tôi sẽ nói bài trước rồi thì tôi sẽ không nhắc lại nhiều ở trong cái bài sau.

**[00:32 - 00:41]** Và các bạn biết là với cái phần bài tập này thì cũng gần tương tự dùng cái phần trước tức là mặc dù chúng ta có nhiều dạng khác nhau.

**[00:41 - 00:48]** Nhưng về cơ bản, cái quy trình mà chúng ta làm hay là các bước làm của bạn nó sẽ giống nhau.

**[00:49 - 00:54]** Thì đầu tiên chúng ta sẽ xem giết với cái bài đầu tiên. Đây cũng phải là bài đầu tiên của chúng ta không?

**[00:54 - 01:05]** Gìa, hình như.

**[01:05 - 01:07]** Có phải đúng không? Có phải bài này không?

**[01:07 - 01:11]** Đại không phải cô ơi.

**[01:11 - 01:12]** Đại không luôn.

**[01:12 - 01:14]** Không hả?

**[01:14 - 01:16]** Thế là bài này bài số 2 à?

**[01:16 - 01:30]** Có phải bài này á? Các bạn kiểm tra xem bài này là bài số 1 hay bài số 2?

**[01:30 - 01:32]** Hay là nó lại là bài khác?

**[01:32 - 01:34]** Bài khác luôn không phải bài nào í?

**[01:34 - 01:36]** Không phải bài nào hay là?

**[01:36 - 01:38]** Bài này là bài The Star.

**[01:38 - 01:42]** Rồi, để yên tôi.

**[01:42 - 01:45]** Chích lại đấy nhé.

**[01:47 - 01:49]** The Star.

**[01:49 - 02:08]** The Star.

**[02:08 - 02:14]** Rồi, hình như bài này nó là bài 3, bài 4 gì đấy?

**[02:14 - 02:22]** Thì thôi, đang nạo thế bởi vì tôi lại đi vào bài này là bài tôi đi chi tiết hơn nên tôi sẽ vẫn chữ bài này để các bạn về sau các bạn sẽ

**[02:22 - 02:26]** lấy đó để các bạn làm đối với cái bài tập sau mà các bạn được giao ở từng sau.

**[02:26 - 02:29]** Tần sau mà các bạn cùng sẽ có một số bài.

**[02:29 - 02:33]** Các bạn làm thì các bạn sẽ up trên hệ thống.

**[02:33 - 02:37]** Và đây là một cái bài mà tôi sẽ chữa trước các bạn.

**[02:37 - 02:44]** Thì ở đây các bạn liu ý là với cái đề bài của các bạn là cái bài này là dạng cho trước các bạn một cái giao diện.

**[02:44 - 02:48]** Nó, một cái phi, tôi gọi là new.php.

**[02:48 - 02:53]** Đề bài thì trong phần bài của các bạn cũng có những cái bài này có dạng như thế này.

**[02:53 - 03:01]** Và các bạn liu ý là bởi những cái gì mà chúng ta đã được cho thì chúng ta sẽ phải tân thủ nó.

**[03:01 - 03:10]** Trong dữ liệu của chúng ta thì tất cả hầu hết các dạng bài của các bạn, nó sẽ có dạng là máy chủ web,

**[03:10 - 03:16]** apache và hệ quản trí có sở dữ liệu MySQL này được cài đặt trên cùng một máy.

**[03:16 - 03:21]** Thì ở đó trước là phần hot của các bạn là các bạn sẽ dùng look của hot.

**[03:21 - 03:26]** Chính là trong phần kết nối của sở dữ liệu để các bạn kết nối tới máy chủ.

**[03:26 - 03:29]** Thì cái tên của máy chủ mà các bạn dùng.

**[03:29 - 03:33]** Hay là cái địa chí IP vậy thì các bạn sẽ dùng look của hot.

**[03:33 - 03:40]** Còn nếu trong giả thuyết giả sử, nếu mà chúng ta đề bài lại cho là máy chủ web

**[03:40 - 03:49]** gọi là một cái server khác và máy chủ có sở dữ liệu ở một server khác có địa chỉ ABCXX.

**[03:49 - 03:54]** Thì các bạn lúc này chúng ta cái nêm của cái kết nối có sở dữ liệu của các bạn.

**[03:54 - 03:59]** Thì nó không phải look của hot mà nó sẽ là IP của máy chủ MySQL.

**[03:59 - 04:04]** Cái này khi mà các bạn học về phần xây dựng ứng dụng web, các bạn đã biết rồi.

**[04:04 - 04:12]** Thì cái tham số đầu tiên chúng ta chính là tham số với IP của máy chủ có sở dữ liệu.

**[04:12 - 04:15]** Trong trường hợp máy chủ có sở dữ liệu vào máy chủ web

**[04:15 - 04:21]** hay máy chủ ứng dụng chúng ta là cung nằm trên một máy thì chúng ta dùng look của hot để thay thế.

**[04:21 - 04:27]** Và ở đây chúng ta có một cái cơ sở dữ liệu tên là FB.

**[04:27 - 04:31]** Cô quên xem hình cô.

**[04:31 - 04:33]** Mình chưa xe hả?

**[04:33 - 04:43]** Rồi. Các bạn lý ý là với đề bài.

**[04:43 - 04:45]** Các bạn nhìn thấy chưa?

**[04:45 - 04:47]** Dạ rồi.

**[04:47 - 04:52]** Rồi. Thì dạng đề bài này là các bạn các bạn đề bài là chúng ta cho một cái form.

**[04:52 - 04:54]** Một cái trang là new.bp.

**[04:54 - 04:57]** Nhưng thực chất là trong này các bạn thấy lất chỉ toàn là gì.

**[04:57 - 04:59]** Mã hhtml.

**[05:00 - 05:07]** Và đây yêu cầu là sửa cái phai này, sao cho để thoảm án cái yêu cầu đặt ra của để bà

**[05:07 - 05:11]** Đó là xây dựng được từ ứng dụng an toàn, ứng dụng thêm sản phẩm an toàn

**[05:11 - 05:18]** Và đây nó có một số cái giả thiết và những cái gì mà chúng ta được cho thì chúng ta sẽ tuân thủ

**[05:18 - 05:20]** Giả thiết của chúng ta

**[05:20 - 05:25]** Ví dụ như ở đây chúng ta thấy giả thiết đó là máy chủ web và máy chủ có sửa liệu lọc trên cùng 1 bạc

**[05:25 - 05:29]** Thì như tôi đã nói với giả thiết này tương ứng mới biết là nó

**[05:29 - 05:34]** Cái tên cơ sở sửa liệu mà các bạn dùng để kết nối cơ sở sửa liệu ở đây chính là localhost

**[05:34 - 05:35]** Tên của server

**[05:35 - 05:40]** Chính các địa chỉ IP của server thì các bạn dùng cho là localhost để thay thế

**[05:40 - 05:42]** Còn nếu giả sửa

**[05:42 - 05:46]** Ở đây cũng sẽ có cái thơ khả năng là có sự biến đổi

**[05:46 - 05:54]** Ví dụ nếu mà tôi lại không cho là 2 cái máy chủ web và máy chủ cơ sở sửa liệu nằm trên cùng 1 máy

**[05:54 - 05:58]** Thì mà tôi lại cho là 2 cái máy chủ này là 2 máy chủ khác nhau

**[05:58 - 06:05]** Thì lúc này cái kết nối của các bạn thì không phải localhost nữa mà nó sẽ phải là địa chỉ của máy chủ cơ sở sửa liệu

**[06:05 - 06:09]** Và 1 cái link cho các bạn thì có thể chúng ta có giả biến đổi như thế

**[06:09 - 06:10]** Thứ 2

**[06:10 - 06:12]** Tên pha chúng ta phố định rồi

**[06:12 - 06:17]** Cơ sở sửa liệu IP chú ý đúng tham số cơ sở sửa liệu

**[06:17 - 06:22]** Tài khoản được sử dụng để kết nối từ ứng dụng web đến cơ sở sửa liệu này là

**[06:22 - 06:27]** CNVKMAT với mất khẩu là IBCA0.1234

**[06:27 - 06:30]** Thì cái này cũng là cái đã cho sẵn và chúng ta không thay đổi

**[06:30 - 06:34]** Và cái này chính là cái mất khẩu để các bạn dùng kết nối cơ sở sửa liệu

**[06:34 - 06:41]** Trong cái query kết nối chứ rất nhiều bạn lại sử dụng nó là 1 cái tay khoảng của ứng dụng web

**[06:41 - 06:44]** Thì cái đây là hoàn toàn xây lòng

**[06:44 - 06:49]** Ghi rõ là tài khoản được sử dụng để kết nối từ ứng dụng web đến cơ sở sửa liệu

**[06:49 - 06:55]** Các bạn kết nối từ mấy chú thì các bạn phải có tham số đầu tiên là IP của mấy chú

**[06:55 - 07:00]** Từ 2 đó là cơ sở sửa liệu của bạn, kết nối ở đây là gì?

**[07:00 - 07:03]** Giống như việc là các bạn đến được địa chỉ nha

**[07:03 - 07:06]** Nhưng bây giờ các bạn phải chỉ dõi là các bạn vào phòng nè

**[07:06 - 07:08]** Hay các bạn để tương ứng biết là các bạn đi học

**[07:08 - 07:17]** Đúng rồi, cái địa chỉ IP của mấy chú thì các bạn mới chỉ được đến 1,4,1 đường chiến thắng

**[07:17 - 07:19]** Tức là các bạn mới vào được học viện kỹ thuật lần má đó

**[07:19 - 07:23]** Còn vấn đề các bạn học lớp nào thì dõi là các bạn chỉ dõi là

**[07:23 - 07:28]** Các bạn học ở lớp 2.1 trả hạn 2.2, tức là cái cơ sở sửa liệu của mình là gì?

**[07:28 - 07:29]** Thì IP

**[07:29 - 07:35]** Sau khi mà các bạn chỉ định được là cái vị trí cú thể thì bây giờ các bạn phải xác thực

**[07:35 - 07:39]** Không phải là ai cũng vào được cái 2.1, 2.2 đó hả?

**[07:39 - 07:44]** Các bạn phải đúng 5 người của cái thành viên của cái phòng đó

**[07:44 - 07:48]** Có không hay là cái ốc cao cái tài khoản mà được cái gì?

**[07:48 - 07:52]** Được vị quyền cho cái việc là cho cái cơ sở sửa liệu đó

**[07:52 - 07:57]** Thì các bạn phải dùng đến một cái tài khoản và ở đây tài khoản tên name là CN

**[07:57 - 08:03]** CN VACAP AT và mật khẩu các bạn sử dụng để xác thực là AVCR cầm 1,2,3,4

**[08:03 - 08:07]** Và các tham số này thì chúng ta có thể có thự sự thay đổi

**[08:07 - 08:12]** Chứ không phải là tôi cho các bạn là dữ liệu FP nó sẽ là FP

**[08:12 - 08:16]** Cơ sở sửa liệu là CN VACAP AT

**[08:16 - 08:20]** Lần sau các bạn nào mà đi thi mà thấy cái bài thêm sản phẩm này

**[08:20 - 08:25]** Mà thấy là như thế này có quyền cái bài mà hôm nay tôi chữa vào là cái liệu thành hồn

**[08:25 - 08:27]** Dâu ông nọ cầm cầm gìa đấy

**[08:27 - 08:34]** Tất cả những cái tham số mà tôi bôi đen, bôi đỏ này ở đây là một người đều có thể thay đổi

**[08:34 - 08:41]** Và có một cái giả thiết nữa đó là chỉ có người dùng

**[08:41 - 08:44]** Hay là chỉ có vai trò là stocker

**[08:44 - 08:48]** Mới có quyền truy cập và cái chức năng này

**[08:48 - 08:52]** Và ở đây chúng ta có cái quyền này thì nó được lấy ở đâu

**[08:52 - 08:56]** Thì nó sẽ được liêu trong biến phiên row

**[08:56 - 09:00]** Và cái này thì giống với các bài trước của các bạn, các bạn có thể

**[09:00 - 09:03]** Loại thì ở đây các bạn sẽ thấy là

**[09:06 - 09:07]** Đây là cơ sở dữ liệu được cho

**[09:07 - 09:11]** Thì chúng ta thấy nó sẽ có 2 bản là mùa rô đắc và category

**[09:11 - 09:14]** Như ở trên bản thì cái này các bạn cũng sẽ tân thủ

**[09:14 - 09:17]** Trường nó có những trường gì như thế nào

**[09:17 - 09:19]** Định giải trường ra làm sao

**[09:19 - 09:22]** Và ở đây là gì? Chúng ta có loại

**[09:22 - 09:26]** Loại này thì sẽ được lấy ở trong, đây loại đây các bạn thấy đây

**[09:26 - 09:28]** Chọn danh mục cho này, chọn loại đây

**[09:28 - 09:31]** Đây, đây

**[09:31 - 09:34]** Chọn danh mục, chọn loại ở đây

**[09:34 - 09:37]** Lại này chúng ta sẽ lấy ở đâu

**[09:37 - 09:41]** Chính là lấy ở trong cái bản category ở trên này

**[09:41 - 09:45]** Đấy, ở đây các bạn sẽ có tưởng 2 bài

**[09:45 - 09:48]** Đây là chúng ta đang phân tích để bài

**[09:48 - 09:51]** Tiếp theo là gì?

**[09:51 - 09:53]** Chúng ta có là khi thành công

**[09:53 - 09:57]** Tức là khi các bạn thêm được sản phẩm thành công

**[09:57 - 09:59]** Ở đây chức năng chúng ta là thêm sản phẩm

**[10:00 - 10:03]** Các bạn sẽ hiển thị một thông báo là sát sếp phùm

**[10:03 - 10:09]** và điều hướng tới trang gọi là lít.psp và trang này đã cho là có sẵn

**[10:09 - 10:14]** và yêu cầu là áp dụng các cơ chế an toàn cho chức năng thêm sản phẩm này.

**[10:14 - 10:18]** Trong đó, đây có một cái này chắc là chung cho tất cả các bạn, các bạn

**[10:18 - 10:21]** là các bạn chỉ áp dụng các cây nguồn của lập trình là html,

**[10:21 - 10:23]** tức là chúng ta lập trình thuần.

**[10:23 - 10:28]** PSP và JavaScript và giao diện ở đây phải là giao diện tiếng việt có dấu

**[10:28 - 10:35]** nên là các cái thông báo hay là các cái thông tin mà các bạn hiển thị thì các bạn sẽ hiển thị dưới dạng tiếng việt có dấu.

**[10:37 - 10:43]** Thì đây là cái vài phần trước khi mà vào thì chúng ta sẽ phân tích để chúng ta biết được là chúng ta sẽ phải xử lý như thế nào.

**[10:43 - 10:53]** Thì bữa cái mai xây dựng dụng web thì catbook của chúng ta nó sẽ có sự giống nhau nắng kể.

**[10:53 - 10:58]** Các bạn sẽ thấy trên đây là tôi đưa cho các bạn cái thang điểm và thang điểm này

**[10:58 - 11:04]** với các bài nó gần tương tự nhau, không phải đồ giống 1 trong 1 trong bởi vì các chức năng nó khác nhau, nó sẽ khác nhau.

**[11:04 - 11:08]** Để các bạn nắm được là mình làm đến đâu thì điểm số của mình như thế nào.

**[11:08 - 11:14]** Tất cả các bước không phải là các bạn làm hết thì các bạn sẽ phải có điểm mà làm đến đâu chúng ta sẽ được điểm đến đó.

**[11:14 - 11:20]** Ví dụ nha đây kết nối phiên các bạn có không phải 25 điểm, xác thực vai trò là không phải 25 điểm nha.

**[11:20 - 11:23]** Kết nối cơ sở dưỡng liệu chỉ đúng cú pháp là không phải 25.

**[11:23 - 11:32]** Đúng tham số, tức là đúng cú pháp các bạn có 1 câu lệnh của các bạn là cái kết nối mà các bạn đã có không phải 5 điểm, tức là cho điểm các bạn rất dễ.

**[11:32 - 11:36]** Diêng cái 1 điểm đầu tiên là gần như ai nhắm mắt cũng có thể là lấy được rồi.

**[11:36 - 11:41]** Với bài 3 điểm nha, các bạn nhìn được cái thang điểm các bạn sẽ biết.

**[11:41 - 11:46]** Diêng với cái bài số bài 3 điểm này thì 1 điểm các bạn lấy trong cầm tay.

**[11:46 - 11:50]** Đấy chỉ khoảng 50 câu lệnh là các bạn đã có ngay 1 điểm rồi.

**[11:50 - 11:55]** Còn các bạn nào mà không có nổi 1 điểm này nữa thì tôi cũng bỏ tay với các bạn.

**[11:56 - 11:58]** Tức là cái thang điểm rất cho điểm các bạn luôn.

**[11:59 - 12:03]** Với bài này thì chúng ta có tiếp theo là các cây yêu cầu liên quan đến sử lý.

**[12:03 - 12:05]** Từng bài cái sử lý này nó sẽ khác nhau.

**[12:06 - 12:10]** Thì truy vấn dưỡng liệu danh mục sản phẩm thì là không phải 25 điểm.

**[12:10 - 12:12]** Hiển thị danh mục nó là không phải 25 điểm.

**[12:13 - 12:19]** Lấy dưới liệu từ form không phải 25, insert vào cơ sở dưỡng liệu không phải 5, điều hướng không phải 25.

**[12:20 - 12:25]** Và các cơ chế an toàn của chúng ta là có các cơ chế như xpx, xn, xr, xr, etc.

**[12:25 - 12:28]** Thì các bạn sẽ có được thường là không phải 5 điểm.

**[12:29 - 12:31]** Không phải 5 đến không phải 75 điểm.

**[12:31 - 12:32]** Đi từng bài.

**[12:32 - 12:35]** Thế đây là cái thang điểm này các bạn nắm được những cái.

**[12:36 - 12:40]** Tức là bất cứ các bạn làm được cái thành phần nào thì chúng ta cũng sẽ được tính điểm từng với thành phần đó.

**[12:41 - 12:46]** Tất nhiên nó các thành phần này thì các bạn thật sẽ thấy là nó có quan hệ với nhau.

**[12:47 - 12:54]** Ví dụ nếu mà rõ ràng các bạn là gì kết nối cơ sở dưỡng liệu mà các bạn không liên quan đến kiểm tra sắc thực thì rõ ràng các bạn thấy là ứng dụng của bạn nó không an toàn.

**[12:55 - 12:56]** Ai cũng có thể dùng được.

**[12:56 - 13:01]** Ông thì cái vấn đề là thứ tự của chúng ta, thường chúng ta sẽ có cái thứ tự của đẹp nó.

**[13:01 - 13:04]** Hay là ví dụ như là kết nối cơ sở dưỡng liệu các bạn không kết nối úng.

**[13:05 - 13:08]** Ông làm sao các bạn truy vấn cơ sở dưỡng liệu đúng không?

**[13:08 - 13:16]** Thì cái này nó sẽ có logic, nó sẽ có các cái kết quả của bước trước thì nó sẽ ảnh hưởng tới cái kết quả của bước sau.

**[13:16 - 13:23]** Dù bước sau các bạn có kết truy vấn đúng này, hiển thị đúng nhưng mà vấn đề kết nối sai thì rõ ràng là các bạn cũng không thể lấy giữ liệu đề hiển tị ra được.

**[13:24 - 13:26]** Nên là chức năng của các bạn sai, nên các bạn lý gì cho tôi.

**[13:28 - 13:31]** Thì đây là cái thang điểm và các bài sau thì tôi sẽ không cho cái thang điểm này.

**[13:31 - 13:36]** Nhưng mà về cơ bản thì nó sẽ gần tương tự như vậy, gần tương tự như vậy.

**[13:36 - 13:43]** Ít nhất là các thành phần bốn cái nội dung đầu tiên và cái nội dung cuối cùng là nó sẽ gần như là dùng hệt nha.

**[13:44 - 13:46]** Để các bạn nắm được.

**[13:46 - 13:49]** Diêng với cái phần này thì ăn 1 điểm dễ như không.

**[13:49 - 13:51]** Nó gọi là cho các bạn 1 điểm luôn.

**[13:52 - 13:54]** Nên các bạn lưu ý.

**[13:55 - 14:01]** Cách chúng ta làm bài thì cái này là những bạn nào mà tôi đã dậy môn công ngày qua ăn toàn rồi thì tôi có nói, đúng không?

**[14:02 - 14:07]** Và khi các bạn thi, các bạn cũng biết cái cách làm rồi nhưng ở đây tôi sẽ lưu ý thêm.

**[14:07 - 14:11]** Tức là ở đây chúng ta sẽ không biết lại tất cả những gì mà đề bài đã cho.

**[14:12 - 14:15]** Các bạn sửa đâu, các bạn sẽ mô tả sửa ở đó.

**[14:15 - 14:16]** Để yêu cầu đề bài là sửa phai.

**[14:17 - 14:18]** Còn bạn nào thích viết cả cũng được.

**[14:19 - 14:22]** Vẫn chấm điểm như mình thừa nhưng các bạn mất công thôi.

**[14:23 - 14:28]** Chúng ta sẽ căn thời gian tổng thời gian của các bạn làm 120 phút để làm 4 bài.

**[14:28 - 14:31]** Nó trong đó có 2 bài lý thiết và 2 bài phần bài tập.

**[14:32 - 14:34]** Đãi thì các bạn sẽ căn cứu thời gian.

**[14:34 - 14:37]** Các bạn viết hết cũng được nhưng các bạn chỉ mất thời gian thôi.

**[14:38 - 14:39]** Điểm các bạn vẫn chấm như mình thừa.

**[14:39 - 14:43]** Tất nhiên là phần viết liên quan đến những gì đề bài cho thì chắc chắn các bạn sẽ không có điểm.

**[14:44 - 14:45]** Bởi vì các bạn nhìn thấy cái thang điểm của chúng ta.

**[14:46 - 14:51]** Trừ khi những bài nào không có phần đau diện thì phần haptm là các bạn mới được điểm.

**[14:52 - 14:56]** Còn những cái mà đã cho rồi thì phần haptm là các bạn sẽ không được điểm.

**[14:57 - 15:00]** Vậy thì cách thức mà chúng ta sẽ...

**[15:00 - 15:07]** Các bạn sẽ thấy, ví dụ ở đây đó là trước dòng 1, các bạn thấy dòng 1 ở đây là gì?

**[15:07 - 15:15]** Đây, trước dòng 1 các bạn, tức là cái này là cái mà tôi li为 khi đã dậy rất là nhiều

**[15:15 - 15:25]** Tức là khi mà các bạn kết nối phiên thì bao giờ nó cũng phải cây session start nó phải nằm ở dòng đầu tiên của file

**[15:26 - 15:33]** Trước cả đốc tài, và mục tiêu của session start đó là gì kết nối với phiên hiện có

**[15:33 - 15:41]** Hoặc nếu không có phiên thì nó sẽ tạo 1 phiên mới, nên là nó phải nằm ở trước dòng số 1

**[15:41 - 15:48]** Và các bạn sẽ thấy ở đây thường chúng ta xử lý nó sẽ liên quan những cái xử lý gì nó sẽ thường là đầu pha

**[15:48 - 15:52]** Này, và cái này trong cái mai khai thác lỗ hỏng các bạn cũng nhìn thấy rõ rồi

**[15:52 - 16:00]** Thường ở đầu phai là những cái xử lý liên quan đến các cái kịch bản ở phía server hay là tác cái mạng UOMPFP

**[16:00 - 16:05]** Sau đó thì phần viết sau chúng ta mới là phần hiển thị liên quan đến giao diện ở phía người dùng

**[16:05 - 16:11]** Thì ở đây trước dòng 1 chúng ta sẽ có các tham số liên quan đến session start chính là khởi tạo phiên

**[16:11 - 16:15]** Và nguyên 1 cái rồng này các bạn được không phải 25 điểm, có phải là cho điểm các bạn đó

**[16:17 - 16:23]** Này, tiếp theo đến phần thứ 2

**[16:23 - 16:27]** Này, nguyên đây rồng số 1 của bạn chính là cái thành phần số 1

**[16:27 - 16:36]** Tiếp theo cái rồng số 2 này chính là thành phần liên quan đến việp của lá

**[16:36 - 16:40]** Kiểm tra vai trò, theo đề bài

**[16:40 - 16:45]** Đề bài, yêu cầu là vai trò như thế nào thì ở đây các bạn liên giữ cho tôi

**[16:45 - 16:49]** Đó là vai trò là gì?

**[16:49 - 16:55]** Này các bạn đẩy ý, bài thì là xô tốc cơ, bài thì là VT, bài thì là AT, vân vân

**[16:55 - 16:57]** Cái này phải chính xác

**[16:57 - 17:01]** Tiếp theo vai trò này được liêu chữ ở biến phiên nào?

**[17:01 - 17:05]** Đây, biến phiên là ý nói đến cái thằng này session

**[17:05 - 17:09]** Cái này các bạn lập trình các bạn biết rõ

**[17:09 - 17:15]** Và biến phiên nào chính là cái tên của biến phiên mà được liêu chữ đó

**[17:15 - 17:20]** Lúc thì là râu, lúc là VT, vân vân, cái này thay đổi thoải mái

**[17:20 - 17:23]** Và các bạn phải buộc phải tân thủ giống hệt

**[17:23 - 17:29]** Thì các bạn thấy là nguyên, bốn, dòng đầu các bạn có không phải 5 điểm có dễ ăn không?

**[17:29 - 17:35]** Rất dễ ăn, biết vội cũng kịp

**[17:35 - 17:39]** Thì đây chính là cái phần liên quan đến phần xác thực

**[17:39 - 17:42]** Chỉ có người dùng có vai trò stop cơ

**[17:42 - 17:47]** Và vai trò này được liêu trong biến phiên râu, thì mới có quyền để truy cập

**[17:47 - 17:52]** Khi mà không có quyền, một là biến phiên chưa được thiết lập

**[17:52 - 17:57]** Và hai là có được thiết lập rồi, những khác vai trò thì chúng ta sẽ không cho di cập

**[17:57 - 17:59]** Thì cái này phải ở đầu trang

**[17:59 - 18:04]** Thì khi đó các bạn sẽ thấy là nó sẽ khi người dùng không có vai trò thì không hiển thị một cái gì cả

**[18:04 - 18:07]** Chứ không phải là sẽ hiển thị cái form để cho các bạn nhập

**[18:07 - 18:13]** Nhưng nó sẽ không hiển thị và nó sẽ thông báo cho chúng ta không có quyền thực hiện trước năng này

**[18:13 - 18:20]** Tiếp thiệu, cái phần thứ hai này của các bạn, a phần này của các bạn, ip này

**[18:20 - 18:27]** Thì đây là phần liên quan đến cơ chế an toàn, chính là cái chống xe rép

**[18:27 - 18:29]** Chính là xe rép tốt gần

**[18:29 - 18:34]** Thì ở đây nếu bạn nào không làm thì chúng bạn sẽ không làm về vấn đề an toàn xe rép

**[18:34 - 18:37]** Thì các bạn sẽ không có cái phần này

**[18:37 - 18:40]** Phần này chính là cái phần liên quan đến xe rép tốt gần

**[18:40 - 18:43]** Hay là chính là chống tấn công liên quan đến xe rép

**[18:43 - 18:47]** Thì chúng ta sẽ có, chúng ta sẽ check xem là gì

**[18:47 - 18:51]** Cái biến này có phiền này có phải là rỗng hay không

**[18:51 - 18:54]** Nếu mà nó là rỗng thì các bạn sẽ thấy là chúng ta sẽ xinh

**[18:54 - 18:58]** Chúng ta sẽ xinh ra một cái dù chuỗi ngẫu nhiên

**[18:58 - 19:01]** Để làm gì để kẹo nữa chúng ta sẽ thấy phần phía sau

**[19:01 - 19:04]** Tiếp theo chúng ta đến phần kết nối cơ sở dữ liệu

**[19:04 - 19:09]** Thì các bạn li为 ở đây là tôi dùng cái kết nối gọi là theo cơ sở gì

**[19:09 - 19:12]** Các bạn dùng dạng nào, các bạn dùng BDO cũng được

**[19:12 - 19:27]** Các bạn dùng MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX, MyX

**[19:27 - 19:30]** Hướng thủ tục phải thống nhất theo hướng thủ tục

**[19:30 - 19:35]** Và vì ba dạng này chúng ta cũng thể vẫn đều triển khai được sản tẩm

**[19:35 - 19:37]** Cũng được cái kết nối

**[19:37 - 19:42]** Thì ở đây các bạn li为 ở đây, riêng cái câu lạnh kết nối ở đây 4 năm

**[19:42 - 19:44]** 1, 2, 3, 4 năm

**[19:44 - 19:47]** Các bạn lại có thêm không phải 5 điểm

**[19:47 - 19:51]** Tức là nguyên cái khung này của chúng ta là 1 điểm ở đây rồi

**[19:51 - 19:52]** Chưa dòng 1

**[19:52 - 19:55]** Thì các bạn li为 ở đây các thang số như tôi đã phân tích

**[19:55 - 19:57]** Mấy chủ là gì này?

**[19:57 - 20:00]** Đây là 2 máy gọi là gì

**[20:00 - 20:03]** có sở dữ liệu và ứng dụng web nằm trên cùng một máy

**[20:03 - 20:09]** nên chúng ta sử dụng thật ngữ là loc hót thay thế, hay là cái nêm nhỉ?

**[20:09 - 20:19]** Ôi, có liệu ý đó là nếu máy chủ có sở dữ liệu không nằm cùng với cùng một máy đối với máy chủ ứng dụng web

**[20:19 - 20:25]** thì lúc này cái loc hót này sẽ phải thay thế bằng địa chỉ IP của máy chủ cơ sở dữ liệu

**[20:26 - 20:32]** Nên là lý ý, đừng có nhầm lẫn lập của máy chủ, IP của máy chủ web nha, mà là máy chủ có sở dữ liệu

**[20:32 - 20:37]** Cái này là cái gì?

**[20:37 - 20:45]** Đây chính là cái ớt cao mà chúng ta dùng để kết nối, hả?

**[20:45 - 20:49]** Kết nối tới cái máy chủ đỏ, tới cái máy chủ đỏ

**[20:49 - 20:54]** Cái là ớt cao mà chúng ta dùng để kết nối, đến máy chủ có sở dữ liệu

**[20:55 - 20:59]** Thì cái này buộc phải tân đủ theo những cái gì mà chúng ta có

**[20:59 - 21:04]** Đây là tên của cơ sở dữ liệu

**[21:04 - 21:08]** Bài tên của cơ sở dữ liệu này sẽ thay đục, tất cả các tham số này có thể thay đục

**[21:08 - 21:10]** Những cái gì là cái gì

**[21:10 - 21:16]** Và các bạn thấy ở đây chúng ta sẽ kiểm tra các cái việc là kết nối thành công hay không thành công

**[21:16 - 21:20]** Thì ở đây có nhiều bạn này khi mà kết nối thành công này

**[21:20 - 21:24]** Các bạn hãy cho phần hiển thị cái lối, đúng chứ?

**[21:24 - 21:27]** Và các bạn lưu ý là nếu mà hãy hiển thị lối ra

**[21:27 - 21:32]** thì chúng ta lại quay lại lại gặp một vấn đề đó là với người dùng hợp lệ thì không sao

**[21:32 - 21:38]** Nhưng với kẻ tấn công thì nó sẽ tương ân với việc là các bạn sẽ hiển thị thông báo lối cho kẻ tấn công

**[21:38 - 21:40]** Và lối ở đây là lối nguyên bản của kết nối

**[21:40 - 21:44]** thì kẻ tấn công sẽ có thể dựa vào đó để khai thác

**[21:44 - 21:47]** Nên là chúng ta cũng sẽ hạn chế cái vấn đề hiển thị lối đó

**[21:47 - 21:51]** mà ở đây chúng ta chỉ hiển thị cái thông báo chung chung như thế này thôi

**[21:51 - 21:54]** Dạ, đó là kết nối, kết sở sẽ được thất bại

**[21:55 - 21:59]** Còn cái phần này là cái phần liên quan đến việc là chúng ta sẽ có cái hiển thị

**[21:59 - 22:02]** Chuyện vấn kết sở liên quan đến

**[22:03 - 22:07]** Hiển thị tương biệt, unicode chúng ta

**[22:08 - 22:11]** Thì đấy là trước rồng số 1 thì các bạn sẽ thêm cái này

**[22:11 - 22:16]** và nguyên cái khối này của các bạn còn có 10 rồng, các bạn đã được 1 điểm

**[22:16 - 22:19]** Tức là tương ân với mỗi rồng các bạn được không phải 1 điểm

**[22:19 - 22:24]** Nó quá dễ ăn luôn, mà bạn nào không được 1 điểm 1 phần này nữa thì

**[22:24 - 22:26]** tôi không biết dạy các bạn cái gì nữa

**[22:28 - 22:32]** Kiếp theo, đấy làm vào đến cái phần là gì, kết nối, kết sở giữ liệu

**[22:32 - 22:36]** Theo đúng cái form của bạn, chúng ta có 1 điểm

**[22:36 - 22:39]** Sau đó thì chúng ta sẽ thực hiện việc là

**[22:39 - 22:43]** xử lý, thì ở đây các bạn sẽ thấy xử lý

**[22:45 - 22:50]** Thì chúng ta sẽ đấy là chúng ta với cái bài này các bạn sẽ có 2 cái kích bản

**[22:50 - 22:55]** phải xử lý, 1 là trong trường hợp là gì, cái form đã được gửi đi

**[22:56 - 22:59]** Thì lúc này các bạn sẽ xử lý là các bạn insert là cơ sở giữ liệu

**[22:59 - 23:02]** Nó chuy vấn cơ sở giữ liệu và insert là cơ sở giữ liệu

**[23:03 - 23:06]** Trong trường hợp ngừng lại, tức là form chưa được gửi đi

**[23:06 - 23:09]** Thì lúc này các bạn sẽ phải là hiển thị form

**[23:10 - 23:12]** Hiển thị cái form đó ra

**[23:12 - 23:16]** Thì ở đây chúng ta, cái đầu tiên ở đây chúng ta đang xử lý đó chính là

**[23:16 - 23:19]** khi form đã được gửi đi rồi

**[23:21 - 23:26]** Ở đây các bạn dùng AI, khi mà các bạn dùng AI thì các bạn hay check đó là gì

**[23:26 - 23:30]** cái method là post, nó hay là guess, tự gửi đi

**[23:32 - 23:36]** Both are guess, tự gửi đi, nhưng cái điều đó là khoả không chính xác

**[23:36 - 23:40]** Và khi các bạn check như thế thì nó có khán nhiều cái trường hợp mà nó sẽ bị lối

**[23:42 - 23:48]** Thì đầu tiên chúng ta sẽ có cái lệnh là kiểm tra xem là cái form chúng ta đã gửi đi chi chưa

**[23:48 - 23:55]** Thông qua cái việc là check xem là cái product, cái giữ liệu trong cái form nó đã được inset hay chưa

**[23:55 - 23:57]** Và nó có khắc rộng hay không

**[23:57 - 24:04]** Nếu mà bởi một cái giữ liệu nào đó mà nó được inset và khắc rộng thì lúc này chúng ta sẽ thực hiện việc là gì

**[24:04 - 24:09]** Thực thi cái vấn đề liên quan đến insert, chúng ta sẽ tiếp tục

**[24:10 - 24:15]** Sau khi form đã gửi đi thì chúng ta sẽ check, đây là cái check liên quan đến serf

**[24:15 - 24:20]** Tương ứng với cái phía trước của bạn

**[24:22 - 24:28]** Thì lúc này chúng ta sẽ check xem là thúc cần mà form gửi đi

**[24:28 - 24:31]** Đây form gửi đi chúng ta sẽ có serf, serf, thúc cần

**[24:31 - 24:34]** Thì cái phần này là tiệu nữa, phần form của bạn sẽ phải sửa

**[24:34 - 24:39]** Nếu các bạn không có phần sửa trong phần form mà bạn có cái này thì các bạn sẽ

**[24:39 - 24:43]** rô nọ cầm cầm vào kia và phần này của bạn là không có ý nghĩa gì cả

**[24:44 - 24:49]** Bởi vì các bạn có gửi cái túc cần trong form đâu mà các bạn có thể check cái này

**[24:49 - 24:54]** Còn season start ở đây chính là cái mà các bạn thích lập rồi

**[24:54 - 24:59]** Ở phía trên, tức là khi mà không có giá trị season start này

**[25:00 - 25:03]** sẽ thế túc cần trong season này mà rỗng thì các bạn xinh cái chuỗi ngỗ nhiên

**[25:03 - 25:07]** nhưng các bạn không chèn vào form thì các bạn cũng sẽ không có phần so sánh cái này

**[25:07 - 25:09]** Nên là chúng ta li ý

**[25:09 - 25:14]** Tức là các cái bài làm chúng ta sẽ có cái sự là gì đồng nhất

**[25:14 - 25:17]** trong cái mạng uống ổn có các bạn không tách rời nhau ra

**[25:17 - 25:22]** Nhưng mà vào cái này và bởi cái cách, cái kia nó sẽ có cái sự liên đối

**[25:22 - 25:27]** Ví dụ ở kia mà các bạn không có phần xinh và phần này cũng không có phần íp được như thế

**[25:27 - 25:32]** Và trong phần form về sau mà các bạn không có phần chèn cái input vào

**[25:32 - 25:35]** thì rõ ràng các bạn không có dữ hiệu để check cái này

**[25:35 - 25:40]** Thì dù các bạn có biết như thế này thì nó sẽ đảy hiện là các bạn không hiểu gì cả

**[25:40 - 25:44]** Và tất nhiên là phần chấm thì sẽ bỏ qua điểm cái này

**[25:44 - 25:49]** Còn nếu nó xếp cho cùng thì là chấm trừ điểm của các bạn rất là nặng

**[25:49 - 25:52]** Nhưng ở đây chúng ta sẽ không trừ phần liên quan đến phần bài này thôi

**[25:52 - 25:55]** Nhưng mà phần liên quan đến cái xếp xếp thôi

**[25:55 - 25:58]** Nhưng không quá là gì nặng tay thôi các bạn

**[25:58 - 26:03]** Chứ còn bản chất ở đây là gì sai tư bản

**[26:03 - 26:06]** Đây là phần lấy dữ liệu, tiếp theo của chúng ta

**[26:06 - 26:08]** Cái này các bạn làm nhiều rồi

**[26:08 - 26:12]** Lấy liên quan đến lấy dữ liệu

**[26:12 - 26:16]** Trong phần lấy dữ liệu này thì các bạn sẽ thực hiện phần lọc tương ứng

**[26:16 - 26:19]** Và cái này chúng ta cũng sẽ có điểm tương ứng của mình nào

**[26:19 - 26:21]** Phần lấy dữ liệu

**[26:21 - 26:24]** của form, form có gì thì các bạn lấy đó

**[26:24 - 26:26]** Sau đó thì các bạn có check đây

**[26:26 - 26:34]** Trong cái phần tới các sản phẩm thì chúng ta không có cái phần là dễ check xem là sản phẩm đã có hay chưa

**[26:34 - 26:38]** Cái này nó hơi khác một chút so cái phần sau

**[26:38 - 26:42]** Tuy nhiên trong cái trường hợp mà yêu cầu các bạn là gì

**[26:42 - 26:45]** Kiểm tra xem sản phẩm có trong cơ sở dữ liệu hay không

**[26:45 - 26:47]** Thì chúng ta sẽ phải xử lý khác

**[26:47 - 26:50]** Còn ở đây lại không có yêu cầu đó nên là chúng ta sẽ check xem là gì

**[26:50 - 26:53]** À nếu mà tất cả các dữ liệu mà được lấy vào rồi

**[26:53 - 26:56]** từ form lấy vào để đều khác giống

**[26:56 - 26:58]** Còn yêu cầu của chúng ta đều khác giống cả

**[26:58 - 27:00]** Thì chúng ta sẽ thực hiện câu truy bấn

**[27:00 - 27:02]** Và ở đây chúng ta có

**[27:02 - 27:05]** Cái truy bấn thì chúng ta sẽ gắn luôn phần an toàn ở đây

**[27:05 - 27:09]** Đó là truy bấn chúng ta sẽ sử dụng câu truy bấn tham sồ hóa

**[27:09 - 27:11]** Tham sồ hóa

**[27:12 - 27:15]** Tham sồ hóa để thực hiện

**[27:15 - 27:18]** Và ở đây các bạn sẽ lưu ý là chuyền tham sồ cho đúng

**[27:18 - 27:21]** Đúng tham sồ và đúng kiểu dữ liệu của tham sồ

**[27:23 - 27:27]** Sau khi mà đây, đây chính là cái yêu cầu tiếp theo của chúng ta đó là gì

**[27:27 - 27:30]** Khi mà check thành công

**[27:30 - 27:32]** Hay là insert là bảng cơ sở dữ liệu thành công

**[27:32 - 27:35]** Thì các bạn sẽ hiển thị một cái alert đây

**[27:35 - 27:36]** Set phone

**[27:36 - 27:37]** Theo đúng yêu cầu

**[27:37 - 27:40]** Và các bạn điều hướng tới

**[27:40 - 27:41]** Trang list

**[27:41 - 27:43]** Và cái này cũng có thể thấy đâu

**[27:43 - 27:45]** Theo yêu cầu đề bài

**[27:45 - 27:46]** Đúng

**[27:46 - 27:48]** Nước lại thì các bạn sẽ hiển thị

**[27:48 - 27:50]** Thông báo thì cái này kính phân ngược lại

**[27:50 - 27:52]** Không biết là có mô tả

**[27:52 - 27:54]** Nếu không có mô tả thì các bạn tìm trình

**[27:54 - 27:56]** Có mô tả các bạn sẽ thực thi theo đúng cái mô tả

**[27:56 - 27:57]** Dạ

**[27:57 - 27:58]** À

**[27:58 - 28:00]** Và trong trường hợp là gì

**[28:00 - 28:03]** Gọi là cái dữ liệu của các bạn là gì

**[28:03 - 28:05]** Nó chưa được thiết lập hoặc là

**[28:05 - 28:06]** Nó rỗng

**[28:06 - 28:08]** Thì chúng ta sẽ hiển thị thông báo là phải

**[28:08 - 28:10]** Viên đây đủ, thông tin bắt buộc

**[28:10 - 28:12]** Là tên, giá trị và danh buộc

**[28:12 - 28:14]** Đấy, đây là trước dòng bồn

**[28:14 - 28:17]** Đấy, đây là trước dòng bồn

**[28:17 - 28:18]** Nha

**[28:18 - 28:20]** Nào thì các bạn sẽ chén cái đoạn má PSP

**[28:20 - 28:21]** Dạ

**[28:21 - 28:22]** Tiếp theo

**[28:22 - 28:24]** Sau dòng số 9

**[28:24 - 28:28]** Dòng số 9 này chính là dòng mà liên quan đến input hidden đây

**[28:29 - 28:31]** Liên quan này xe rẻ tốt gần

**[28:31 - 28:34]** Nếu không có dòng này thì coi như tất cả những cái

**[28:34 - 28:36]** Lúc trước mà tôi đã nói với các bạn

**[28:36 - 28:38]** Ví dụ như cái ip ở đây

**[28:39 - 28:40]** Nó

**[28:40 - 28:41]** Và cái

**[28:41 - 28:43]** ip ở đây

**[28:43 - 28:46]** Nó không có giá trị gì cả

**[28:46 - 28:46]** Dạ

**[28:46 - 28:48]** Tất cả các bạn 2 báo nhưng các bạn không dùng

**[28:48 - 28:50]** Đấy

**[28:50 - 28:52]** Thì dòng số 9 là dòng nào

**[28:52 - 28:53]** Ở đây các bạn có thể nhìn ở đây

**[28:53 - 28:55]** Thấy ở đây nó là sau dòng số 9

**[28:55 - 28:57]** Tức là miễn làm sao nó nằm trong form

**[28:57 - 28:59]** Ở đây tôi chọn là dòng số 9

**[28:59 - 29:02]** Các bạn chọn là dòng số 11, 12, 13, 14, 15

**[29:02 - 29:03]** Cúc được

**[29:03 - 29:05]** Miễn làm sao nó sẽ nằm trong khoảng từ số 9

**[29:05 - 29:07]** Cho đến số 21

**[29:07 - 29:13]** Ở đây các bạn để ở đâu cũng được

**[29:13 - 29:15]** Nó không có khác nhau

**[29:15 - 29:16]** Miễn là trong form

**[29:16 - 29:17]** Dạ

**[29:17 - 29:19]** Cái này là cái mà các bạn miễn là trong form

**[29:19 - 29:22]** Và ở đây bí dụ của tôi đó là dòng số

**[29:22 - 29:23]** Sau dòng số 9

**[29:23 - 29:24]** Dạ

**[29:24 - 29:27]** Và khi mà bí dụ cái mảng của tôi nó thay đổi một chút tôi kéo lên

**[29:27 - 29:30]** Nó lên dòng khác và xuống dòng khác

**[29:30 - 29:32]** Thì các bạn phải biết cách tìm trình khác nhau

**[29:32 - 29:33]** Dạ

**[29:34 - 29:36]** Đấy thì các bạn sẽ thấy ở đây này

**[29:36 - 29:37]** Cái nem này này

**[29:37 - 29:41]** Nó phải thống nhất với cái nem ở bên trên mà các bạn đây

**[29:41 - 29:43]** Đây chính là cái bót xe ra tức cần

**[29:43 - 29:45]** Các bạn không dùng xe ra

**[29:45 - 29:47]** Tức là các bạn dùng xe ra tức không

**[29:47 - 29:50]** Thì các bạn phải tương ứng với cái form này của các bạn là

**[29:50 - 29:52]** Đúng cái xe ra tức không

**[29:52 - 29:54]** Đấy hai thằng này phải đồng nhập được nhau

**[29:54 - 29:55]** Dạ

**[29:55 - 29:57]** Đấy tương tự như thế

**[30:00 - 30:03]** Xin sân của các bạn, xin sân ở đây các bạn là sế rế thúc ẩn

**[30:03 - 30:07]** Thì nó là cái gì thì nó phải đồng nhất về cái xin sân ở đây của các bạn

**[30:08 - 30:12]** Đấy, và cái này nó là cái tham số mà các bạn tùy chỉnh

**[30:12 - 30:15]** Bởi vì đề bài không... không... không... không... đưa ra giả thiết

**[30:15 - 30:20]** Nho, bạn không thích tu, viết là viết giải dòng sế rế thúc ẩn

**[30:20 - 30:22]** Bất các bạn viết ngắn, viết như thế nào cũng được

**[30:22 - 30:26]** Miết làm sao cho những cái mà cái tham số này nó phải thống nhất với nhau

**[30:26 - 30:28]** Nhờ, đấy

**[30:29 - 30:33]** Ở trong phần in, boot hidden, đấy là 2 cái liu ý của chúng ta

**[30:33 - 30:37]** Đó là cái sế sân này phải đồng nhất với cái sế sân kia

**[30:37 - 30:39]** Dạ

**[30:39 - 30:46]** Và cái nem này phải đồng nhất với cái nệ về phần post mà các bạn lấy nó là gì

**[30:46 - 30:48]** Đấy là cái liu ý cho các bạn

**[30:48 - 30:53]** Thì cái sau dòng số 9 này chính là phần chén cái sế rế thúc ẩn

**[30:53 - 30:57]** Nó hay là chính là trong cái tấn công cái sế rế thúc ẩn mà tôi vừa nói

**[30:57 - 31:02]** Tiếp đeo là sau dòng thứ 18, sau dòng thứ 18 là thì đã sửa dòng thứ 18

**[31:02 - 31:05]** Thì dòng thứ 18 của các bạn là đây là gì

**[31:05 - 31:06]** Các bạn nhìn cho tôi

**[31:06 - 31:10]** Dòng thứ 18 của chúng ta ở đây đó chính là cái

**[31:10 - 31:13]** Đây, cái option

**[31:13 - 31:19]** Hay chính là hiển thị cái danh sách các cái loại sản phẩm

**[31:19 - 31:21]** Ô, hay danh một sản phẩm đấy

**[31:21 - 31:24]** Thì các bạn cái này sẽ căn chứ vào đề bài

**[31:24 - 31:26]** Nếu mọi đề bài ở đây là gì

**[31:26 - 31:30]** Cho các bạn là select rồi thì các bạn sẽ sửa cái phần 18 này

**[31:30 - 31:33]** Nếu mới chưa cho thì các bạn có multa thì các bạn sẽ phải diền đầy đủ

**[31:33 - 31:37]** Thì căn cứ vào cái đề bài cho cái gì các bạn sẽ sửa đổi

**[31:37 - 31:41]** Thì ở đây chúng ta sẽ đầy chúng ta sẽ sửa đổi liên quan đến có option value này

**[31:41 - 31:42]** Ông chọn danh bùng này

**[31:42 - 31:45]** Thì lúc này các bạn sẽ phải đổ dữ điệu ra ở đây

**[31:45 - 31:49]** Thì chính là cái dòng thứ 18 ở đây tôi sẽ sửa cái dòng này

**[31:50 - 31:52]** Sửa dòng này

**[31:52 - 31:54]** Sửa như thế nào

**[31:55 - 31:59]** Thì ở đây các bạn sẽ thấy đó là phần liên quan đến truy vấn cư sở dữ liệu trong bảng

**[31:59 - 32:02]** Category theo đúng yêu cầu đề bài cho

**[32:02 - 32:04]** Very ra

**[32:04 - 32:09]** Nếu mà số, tức là chúng ta thấy có danh sách sản phẩm nó khác rỗng

**[32:09 - 32:14]** Thì chúng ta sẽ phải hiển tỷ tất cả cái danh sách sản phẩm vào đây

**[32:14 - 32:18]** Thì ở đây tôi dùng y, các bạn đã không dùng y để các bạn có thể dùng for, dùng gì tuy các bạn

**[32:18 - 32:20]** Các bạn biết không?

**[32:20 - 32:25]** Ở ngoài ở đây tôi sẽ hiển thị từng dòng của cái gọi là từng cái dòng

**[32:25 - 32:29]** Hay là từng cái bản ghi mà tôi truy vấn được ở bên trên

**[32:29 - 32:31]** Tôi truy vấn được ở bên trên

**[32:31 - 32:36]** Và tôi sẽ hiển thị ra thì các bạn lưu ý ở đây cái option đây

**[32:36 - 32:43]** Lúc này cái value của tôi chính là cái ID của sản phẩm đỏ

**[32:43 - 32:47]** Cái loại sản phẩm đỏ

**[32:47 - 32:52]** Và cái phần này chính là phần hiển thị cho người dùng nhìn thấy

**[32:52 - 32:55]** Tức là tên của loại sản phẩm

**[32:55 - 33:00]** Tức là khi người dùng chọn tên thì tương ứng với cái ID của sản phẩm đỏ

**[33:00 - 33:04]** Nó sẽ được gửi tới cho phía server

**[33:04 - 33:08]** Và trong dòng vưới 18 chúng ta có sửa đổi thế này

**[33:08 - 33:12]** Tại sao lại sửa gửi cho phía server thì các bạn nhìn thấy ở đây

**[33:12 - 33:14]** Trong cái phần insert của các bạn này

**[33:14 - 33:17]** Nó có cái category ID này

**[33:17 - 33:21]** Thì cái mà tôi muốn gửi đến ở đây chính là cái category ID đỏ

**[33:21 - 33:24]** Các bạn, category ID này

**[33:24 - 33:28]** Lấy theo cái hướng category ID

**[33:28 - 33:31]** Và cái này thì các bạn đây

**[33:31 - 33:34]** Thì nó sẽ chính là cái cast ID này

**[33:34 - 33:38]** Chính là cái ID trong cái bản category của các bạn

**[33:38 - 33:41]** Tất cả những lần này nó sẽ có sự đồng bộ nhau

**[33:41 - 33:43]** Và tại sao lại là gì?

**[33:43 - 33:45]** Cái value lại là cái ID chứ không phải là cái nem

**[33:45 - 33:47]** Gòn mà cái hiện thị này là cái nem

**[33:47 - 33:49]** Đấy là cái limit

**[33:49 - 33:52]** Thì ở đây chúng ta sẽ phải sửa dòng thứ 18 nhit qua

**[33:52 - 33:58]** Và những cái này thì các bạn sẽ thấy là chúng ta sẽ phải có sửa thống nhất đồng bộ với nhau

**[33:58 - 34:02]** Giờ, dụ ở đây là category thì trong cái biến ở đây

**[34:02 - 34:05]** Thì phải thỏa mãn cái đề bài

**[34:07 - 34:10]** Đề bài tôi cho nó là cái gì

**[34:10 - 34:14]** Chứ không phải ở đây tôi cho là category ID

**[34:14 - 34:16]** Tôi chỉ biết là ID, không, các bạn vẫn là category ID

**[34:16 - 34:18]** Thì ở đây là chắc chắn nó sẽ xa

**[34:18 - 34:20]** Nên là các bạn như vậy

**[34:20 - 34:24]** Đấy là sau dòng thứ, sửa dòng thứ 18

**[34:26 - 34:33]** Thì đấy là toàn bộ phần bài số 1

**[34:33 - 34:37]** Và bài này thì các bạn sẽ đụt ra cho các bạn trong tuần sau

**[34:37 - 34:41]** Tôi bị nhầm thứ tự có cái bài

**[34:41 - 34:45]** Với cái phần trưởng này thì có bạn nào có thắc mắc có cơ hỏi gì không?

**[35:00 - 35:04]** Các bạn đã giọt rồi đúng không?

**[35:09 - 35:11]** Nếu các bạn giọt rồi thì các bạn

**[35:12 - 35:13]** gửi số 1 cho tôi

**[35:33 - 35:34]** Rồi ok

**[35:35 - 35:36]** Tiếp theo

**[35:38 - 35:42]** Chúng ta xa cái bài tiếp theo. Chính như tôi nói là với bài số 1

**[35:42 - 35:45]** thì tôi sẽ đi chi tiết vào cả cái

**[35:45 - 35:47]** mạng nguồn tưởng của các bạn là gần như là gì

**[35:47 - 35:50]** Chữ 1 cái chi tiết cho các bạn, các bạn chỉ thêm sự

**[35:50 - 35:52]** ghiếp nó lại với nhau

**[35:52 - 35:55]** Nhưng riêng đến bài từ bài sau thì tôi sẽ chỉ đưa ra

**[35:55 - 35:57]** cái định hướng cho các bạn, và các bạn sẽ

**[35:57 - 36:00]** phải làm theo cái cách tương tự

**[36:00 - 36:03]** với cái bài số 1 đó. Thì với bài số 2 này

**[36:03 - 36:06]** thì là chính là bài các bạn đẳng là, và với bài này

**[36:06 - 36:09]** thì các bạn cũng ổn dạng cái bài đó là

**[36:09 - 36:11]** các bạn đã có 1 cái

**[36:11 - 36:14]** rau diện, cho trước 1 cái rau diện

**[36:14 - 36:18]** là 1 cái phai, và yêu cầu bằng các bạn sửa phai này

**[36:18 - 36:21]** thì ở đây các bạn cũng có 1 số cái tâm số mà tôi có

**[36:21 - 36:23]** nốt bôi động đây, thì các bạn lưu ý

**[36:23 - 36:26]** nó sẽ có cái sự thay đổi, ví dụ cơ sở dữ liệu bài này

**[36:26 - 36:29]** không phải là sb nữa mà sb1, nhá, thì rõ ràng

**[36:29 - 36:32]** chúng ta phải thay đổi tương, tài khoản cũng

**[36:32 - 36:36]** phải là tài khoản khác, và mật khẩu cũng là mật khẩu khác

**[36:36 - 36:39]** và ở đây chúng ta có 1 cái phai, gọi là

**[36:39 - 36:40]** phaiupdate.bp

**[36:44 - 36:47]** phaiupdate.bp, cơ sở dữ liệu thì chúng ta có

**[36:47 - 36:50]** cơ sở dữ liệu tương tự như bài trước

**[36:50 - 36:53]** ở đây là cái trang, mà các bạn ở đây thì chính là trang

**[36:53 - 36:56]** sửa sản phẩm, và cái sửa sản phẩm này

**[36:56 - 36:58]** thì các bạn sẽ tế là cái logic

**[36:58 - 37:00]** sửa lý của chúng ta nó sẽ khác nhau

**[37:00 - 37:04]** nè, thì ở đây các bạn thấy yêu cầu chúng ta đó là gì

**[37:04 - 37:08]** hiển thêm cái thông tin sản phẩm, có cái ID bằng product ID

**[37:08 - 37:12]** được gửi theo phương túc post, ở đây là những cái

**[37:12 - 37:15]** tự hòa mà các bạn lưu ý, có ID

**[37:15 - 37:18]** ồ, ID ở đâu, chính là cái ID ở đây này

**[37:19 - 37:22]** bằng product ID và gửi theo phương

**[37:22 - 37:26]** post thì tương ứng với là 1 cái biến

**[37:26 - 37:29]** product ID trong cái mạng post của chúng ta

**[37:29 - 37:31]** hay là cái ký của chúng ta là product ID

**[37:31 - 37:34]** còn mạng của chúng ta là mạng post được gửi đi

**[37:34 - 37:38]** sau đó thì nó sẽ sửa thông tin

**[37:38 - 37:41]** của sản phẩm của ID tương ứng

**[37:41 - 37:46]** có cái ID tương ứng ở trên

**[37:46 - 37:49]** và lưu vào cơ sở dữ liệu, tức là khi

**[37:49 - 37:52]** mà các bạn thấy là đầu tiên là cái

**[37:52 - 37:55]** biến post ID của bạn có giá trị

**[37:59 - 39:29]** rồi chúng ta quay lại nhé

**[39:29 - 39:31]** thì ở đây các bạn sẽ thấy là chúng ta sẽ có

**[39:31 - 39:34]** chính cái những cái gạch đầu dòng này, chính là những cái kịch bản

**[39:34 - 39:37]** mà các bạn sẽ phải xử lý, thì ở đây các bạn sẽ thấy có 1

**[39:37 - 39:39]** nó là hiển thị thông tin, tức là có sẽ có 1 cái ip

**[39:39 - 39:41]** liên quan đến hiển thị thông tin

**[39:41 - 39:44]** tương 2 là cái ip sửa thông tin, sản phẩm của ID tương ứng

**[39:44 - 39:47]** tức là chúng ta sẽ có 1 cái ip tương 2 nữa

**[39:47 - 39:51]** và tức 3 là có cái thành công hiển thị sất sát phôn này

**[39:51 - 39:57]** và tương tự chúng ta cũng sẽ phải có cái phần liên quan đến quyền

**[39:57 - 40:00]** và biến phiên đúng này chúng ta là tên biến phiên

**[40:00 - 40:04]** Và cái này các bạn cũng phải sửa đổi tương cho nó phù hợp

**[40:04 - 40:07]** với yêu cầu của đề bài, các cái dữ liệu mà đề bài đưa ra

**[40:07 - 40:26]** Rồi thì cũng tương tự như bài trước thì các bạn cũng sẽ thấy

**[40:26 - 40:31]** trước dòng 1 thì cái này là cái lo dịch chung rồi như tôi đã nói là

**[40:31 - 40:35]** Hầu như các cái máng nguồn sử lý

**[40:35 - 40:38]** TP sẽ nằm ở trước dòng 1

**[40:38 - 40:44]** Đa phần kể cả các bạn thấy là cái máng nguồn mà tự đưa cho các bạn trong phần khai tác

**[40:44 - 40:47]** Cộng tương tự như thế, đấy là cái lo dịch sử lý

**[40:47 - 40:52]** Thì trước dòng 1 thì các bạn sẽ sử lý liên quan để khởi tạo phiên như thế nào bài trước đã làm rồi

**[40:52 - 40:54]** Kiểm tra phiên trước cập như thế nào bài trước cũng có rồi

**[40:54 - 40:57]** Tạo xé, rép, túc cần như thế nào bài trước cũng có đấy

**[40:57 - 41:03]** Tức là các bạn có rất nhiều dạng bài như các bạn thấy là nó sẽ có chung một cái mô típ

**[41:03 - 41:07]** Vào cái mốt điểm thì bài nào cũng ăn được rồi, nó kết nối cơ sở rất đẹp

**[41:07 - 41:10]** Cộng như thế rồi, chỉ thay tham số phải không?

**[41:10 - 41:12]** Đây là 1 điểm ngon lành rồi

**[41:12 - 41:15]** Ai mà không ăn được 1 điểm này thì đừng có học tôi nữa

**[41:15 - 41:17]** Dạ

**[41:17 - 41:18]** Đấy

**[41:19 - 41:22]** Tiếp niệm, đây là cái phần nó sẽ khác đây

**[41:22 - 41:25]** Giêng cái phần đầu này

**[41:25 - 41:26]** Bài nào cũng giống nhá

**[41:26 - 41:30]** Tức là 1 điểm là cho các bạn rồi các bạn học thuộc y thế các bạn hiểu

**[41:30 - 41:32]** Giêng cái đấy là các bạn có 1 điểm

**[41:32 - 41:35]** Trong cái phần bài tập xây dựng ứng dụng em ăn ta

**[41:35 - 41:36]** Xây dựng ứng dụng em ăn ta

**[41:36 - 41:40]** Thay mà tham số còn không biết thay nữa thì tôi chịu luôn rồi

**[41:40 - 41:41]** Dạ

**[41:41 - 41:43]** Còn không bằng cái bột nữa rồi

**[41:43 - 41:45]** Dạ

**[41:45 - 41:48]** Chỉ có cho cái gì thay cái đấy mà không cho vào được nữa thì chịu

**[41:48 - 41:49]** Đấy

**[41:49 - 41:51]** Thì ở đây chúng ta sẽ có

**[41:51 - 41:54]** Một cái như tôi đã nói là

**[41:54 - 41:55]** Một cái íp

**[41:55 - 41:56]** Đó

**[41:56 - 41:59]** Cái íp đầu tiên đó là íp EZ này

**[41:59 - 42:01]** Chọn thấy EZ4 BroLac

**[42:01 - 42:02]** Đấy

**[42:02 - 42:05]** Chính là đây bột BroLac này

**[42:05 - 42:06]** Đấy

**[42:06 - 42:10]** Đó là bằng bột ID được gửi theo phương tức bốt

**[42:10 - 42:11]** Dạ

**[42:11 - 42:15]** Ở đây của tôi là cái F thì các bạn phải thay ghét từng ứng

**[42:15 - 42:17]** Ví dụ không phải BroLac ID nữa mà nó chỉ là ID

**[42:17 - 42:20]** Không thì các bạn sẽ thay ID từng ứng

**[42:20 - 42:20]** Dạ

**[42:20 - 42:22]** Đấy

**[42:22 - 42:25]** Và nếu EZ này cái giá trị này đó là

**[42:25 - 42:26]** Giá trị này đã được thiên lập rồi

**[42:26 - 42:29]** Và cái gì

**[42:29 - 42:31]** PNM

**[42:31 - 42:33]** Đã có giá trị

**[42:33 - 42:35]** Đấy

**[42:35 - 42:38]** Đúng là cái trường hợp này đó là trường hợp là gì

**[42:38 - 42:40]** Các bạn đã submit cái

**[42:40 - 42:42]** Cái form

**[42:42 - 42:42]** Nóng

**[42:42 - 42:44]** Submit cái form của các bạn

**[42:44 - 42:46]** Cái form nào chính là cái form này này

**[42:46 - 42:48]** Thật là khi người dùng nhập dưới liệu rồi

**[42:48 - 42:50]** Sửa dưới liệu rồi

**[42:50 - 42:54]** Các bạn submit thì các bạn sẽ thấy ở đây tôi có PNM này

**[42:54 - 42:57]** Và cái việc là gì chúng ta check như thế nào

**[42:57 - 42:58]** Quay lại bài số 1

**[42:58 - 43:01]** Vài số 1 đây

**[43:01 - 43:04]** Đây, cái phần này chính là phần check đây

**[43:04 - 43:07]** Có ăn sẵn rồi bây giờ chỉ việc thay thế vào

**[43:07 - 43:09]** Ngay cái dòng đầu tiên

**[43:09 - 43:11]** Yêu cầu check cái gì các bạn check đúng

**[43:11 - 43:13]** Mẫu thì có sẵn rồi

**[43:13 - 43:15]** Đấy

**[43:15 - 43:21]** Thì khi mà cái điều kiện này thỏa má tức là tương ương với trường hợp là form đã được gửi đi

**[43:21 - 43:25]** Thì lúc này chúng ta sẽ xử lý cập nhật cơ sở dưới liệu

**[43:25 - 43:27]** Thì cái phần G vẫn lấy dưới liệu như thế nào

**[43:27 - 43:30]** Chuy vấn cơ sở dưới liệu ra làm sao

**[43:30 - 43:33]** Hay là gì thực thi cơ dưới vấn như thế nào

**[43:33 - 43:34]** Quay lại bài số 1

**[43:34 - 43:39]** Bây giờ phải thay là insert bằng update

**[43:39 - 43:41]** Và update như thế nào thì các bạn phải tự biết

**[43:41 - 43:46]** Chứ không phải là bây giờ tôi lại cầm tay chỉ tương biệt cho các bạn

**[43:46 - 43:49]** Thì cái phần này là phần cập nhật cơ sở dưới liệu

**[43:49 - 43:52]** Đấy là cái íp đầu tiên

**[43:52 - 43:54]** Và cái íp này phải đóng xong lại

**[43:54 - 43:56]** Nhờ

**[43:56 - 43:58]** Trong dược hợp còn lại

**[43:58 - 44:00]** Nó còn eo

**[44:00 - 44:01]** Là gì?

**[44:01 - 44:05]** Nếu mà chỉ có cái gì

**[44:05 - 44:08]** Cái post bụi ra cái đi này đã được xam lập giá trị

**[44:08 - 44:10]** Đức là nó được ISF này

**[44:10 - 44:14]** Nó được tiết lập và nó có giá trị là gì khác dỗ này

**[44:14 - 44:15]** Đúng rồi

**[44:15 - 44:18]** Thì lúc này các bạn sẽ xử lý hiển thị tông tin của sản phẩm

**[44:18 - 44:20]** Hiển thị tông tin mà cách nào

**[44:20 - 44:22]** Đó chính là các bạn select

**[44:22 - 44:26]** Cái sản phẩm trong bán

**[44:26 - 44:28]** Bụi ra

**[44:28 - 44:29]** Đấy

**[44:29 - 44:30]** Với

**[44:30 - 44:33]** Where ID bằng

**[44:33 - 44:35]** Post bụi ra ID

**[44:35 - 44:37]** Đấy là các bạn trì vần xong

**[44:37 - 44:41]** Trì vần xong thì rõ ra lúc này là các bạn phải đổ ra

**[44:41 - 44:42]** Thỏm

**[44:42 - 44:44]** Đây các bạn sẽ phải đổ ra đây

**[44:44 - 44:45]** Tức ứng

**[44:45 - 44:47]** Cái giá trị ở đây nó là cái gì?

**[44:47 - 44:48]** Ờ

**[44:48 - 44:51]** Giá trị ở đây nó là cái gì các bạn sẽ phải đổ ra

**[44:51 - 44:54]** Để cho người dùng nhìn thấy và chỉnh sửa

**[44:54 - 44:55]** Đấy

**[44:55 - 44:57]** Tech area ở đây nó là cái gì?

**[44:57 - 44:59]** Từ các bạn sẽ phải đổ ra

**[45:00 - 45:05]** Đấy, tương ơn cái này nó là cái gì? Các bạn sẽ phải đủ ra.

**[45:05 - 45:10]** Đây, các bạn thấy là với bài này, tôi không cho option trước, mà chỉ là một rồng comment thôi.

**[45:10 - 45:17]** Đấy, thì lúc này các bạn sẽ không phải là sửa rồng thứ 17 được, không phải sửa rồng thứ 18 được.

**[45:17 - 45:19]** Mà các bạn sẽ phải là gì?

**[45:19 - 45:25]** Dưới rồng thứ 17, thêm dưới rồng thứ 18. Các họ trên rồng thứ 18, các bạn làm gì đó?

**[45:25 - 45:26]** Thì nó sẽ khác nhau.

**[45:27 - 45:35]** Nào, thì ở đây các bạn sẽ phải đổ dưới liệu ra. Đó, đổ dưới liệu ra thì cái việc là

**[45:35 - 45:39]** truy vấn, hiển thị thông tin như thế nào thì ở đây phần phía sau chúng ta sẽ có.

**[45:39 - 45:43]** Thì cái đầu tiên chính là các bạn sẽ phải select cơ sở dưới liệu.

**[45:43 - 45:52]** Nó, cái này các bạn giống như bài trợ trước, select cơ sở dưới liệu.

**[45:52 - 46:03]** Với cái ID mà các bạn đã có đây chính là ID bằng, where ID bằng cái post,

**[46:03 - 46:04]** where cái này.

**[46:07 - 46:13]** Sau đó thì khi mà các bạn sẽ đổ xong và các bạn check xem là nó có nhận được dưới liệu hay không?

**[46:13 - 46:16]** Nếu mà team thấy thì các bạn sẽ thay đổi.

**[46:16 - 46:19]** Tiếng theo là gì?

**[46:19 - 46:23]** Lên quan đến CSRF, tức là ở đây sau rồng thứ 9 các bạn trèn CSRF tức quần.

**[46:23 - 46:29]** Trèn như thế nào? Bài số 1 đã nói chính là trèn input hidden của các bạn.

**[46:30 - 46:33]** Hông phải là rồng thứ 9, rồng thứ 10, rồng 11 cũng được.

**[46:33 - 46:38]** Tiếp niệm, cái mà tôi đã nói với các bạn là các bạn đổ dưới liệu ra.

**[46:38 - 46:43]** Thì ở rồng thứ 11 này, các bạn sẽ thấy là 11, 13 và 15 sẽ sửa.

**[46:43 - 46:46]** Trong đó 11 sửa 11 và 13.

**[46:46 - 46:52]** Đây, 11 và 13 ở đây chính là những mũi tên mà tôi có, mũi tên đỏ đây tôi đưa cho các bạn đây.

**[46:55 - 46:58]** Thì lúc này các bạn phải đổ dưới liệu vào để nó hiền thị cho người dùng.

**[46:59 - 47:04]** Thì ở rồng thứ 11 thì các bạn sẽ trở đổi thì ở đây là sửa cái gì thì tôi chỉ viết cái đấy.

**[47:04 - 47:07]** Chứ không phải viết cả cái rồng số 11 ra.

**[47:07 - 47:12]** Và ở đây các bạn sẽ thấy là tôi viết rất là ngắn gọi nó, value bằng cái gì đó.

**[47:12 - 47:15]** Sửa như thế nào, thay đổi cái gì thì tôi chỉ viết cái đó.

**[47:15 - 47:19]** Rồng thứ 13 cũng tương tự như thế, tôi đổ cái giá trị là price ra.

**[47:19 - 47:24]** Rồng thứ 15 thì lúc này tôi sẽ không đổ được cái giá trị nào.

**[47:24 - 47:28]** Tức là không có cái value bằng hay là cái gì chống để bằng.

**[47:28 - 47:33]** Mà tôi phải sửa lại cả cái đoạn rồng đó thì tôi lúc này tôi phải viết là sửa rồng thứ 15 thanh.

**[47:33 - 47:37]** Thì tôi phải viết toàn bộ cái rồng thứ 15 ra ở đây.

**[47:37 - 47:40]** Bởi vì là nó sẽ đổ ở trong cái giữa 2 cái thể.

**[47:40 - 47:44]** Chứ nó không có cái nằm ở trong cái gặp thể value có sẵn.

**[47:44 - 47:47]** Thì phần mô tả nó sẽ khó hơn, lặng nhàng hơn, khó hiểu hơn.

**[47:47 - 47:51]** Nên là tôi lựa chọn cái cách tức là tôi sửa cả rồng.

**[47:51 - 48:00]** Còn ở trên rồng 11, 12, 13 thì chúng ta thấy là chúng ta sẽ dễ dàng cái value hiểu.

**[48:00 - 48:02]** Chỉ rõ cái vị trì các bạn sửa đổ.

**[48:02 - 48:06]** Thì các bạn chỉ viết đơn giản như thế này.

**[48:06 - 48:11]** Thay vì các bạn viết lại toàn bộ của cái rồng đó thì sửa cái gì chúng ta sẽ thay cái đó.

**[48:11 - 48:16]** Đây chính là 3 cái mũi tên mà tôi có nói với các bạn.

**[48:17 - 48:22]** Tiếp theo là đến cái phần sửa lý cái phần hiển thị danh sách này.

**[48:22 - 48:27]** Hiển thị danh sách mà tôi khoanh rõ cho các bạn đây.

**[48:27 - 48:31]** Thì cũng giống như cái kia thôi, giống bài mồ thôi.

**[48:31 - 48:36]** Nhưng ở đây các bạn thấy là cái cách mà tôi mô tả lại khác.

**[48:36 - 48:43]** Không phải là gì sửa rồng thứ 17 mà làm gì sau rồng thứ 17.

**[48:43 - 48:47]** Và làm như thế nào thì quay lại bài số 1.

**[48:47 - 48:50]** Rồng hết như bài số 1.

**[48:50 - 48:55]** Đấy, thì đấy là về cái bài số 2.

**[48:55 - 49:01]** Thì bản thân bài số 2 này nó sẽ tương ngương với bài số 1 của các bạn đã rực ra các bạn.

**[49:01 - 49:09]** Với bài này có bạn nào có có hỏi gì không?

**[49:09 - 49:15]** So với phần bài làm của mình có sai hay là có vấn đề gì chưa chính xác không?

**[49:22 - 49:28]** Khi mà tôi rửa xong thì bản thân các bạn phải xoay lại phần bài tập của các mình.

**[49:28 - 49:36]** Và xoay lại xong thì các bạn sẽ lại gửi lại cái bài tập đó trên cái nhóm lớp các bạn vẫn có thể gửi lại được, đúng không?

**[49:36 - 49:42]** Có gửi lại được không các bạn?

**[49:42 - 49:43]** Có gửi lại được ạ.

**[49:43 - 49:47]** Đó đấy, thì các bạn sẽ gửi thêm vào chứ không phải gửi lại nữa.

**[49:47 - 49:50]** Và quan tâm ghi rõ là bài sửa vào đây cho tôi.

**[49:50 - 49:54]** Tương ngương với tương bài các bạn sẽ up cái phần bài sửa của các bạn.

**[49:54 - 49:59]** Chứ không phải là tôi rửa xong là các bạn biết thế thôi mà bản thân các bạn phải làm lại trong vào.

**[50:00 - 50:04]** chúc bảnh ra gửi lên, xem là mình sửa như thế nè

**[50:04 - 50:06]** xem đã sửa là chính xác hay chưa

**[50:07 - 50:09]** chứ không phải là tôi chữa cho vui đâu nha

**[50:09 - 50:11]** nên các bạn lý ý

**[50:12 - 50:15]** thì với cái bài này có ai có có hỏi gì không

**[50:18 - 50:19]** các bạn đã nắm nữa chưa

**[50:22 - 50:25]** thì với cách làm như thế này thì các bạn sẽ thấy

**[50:25 - 50:29]** là với cái bài của mình, mặc dù là các bạn viết dưới dòng viết thì nó sẽ chậm hơn

**[50:29 - 50:31]** so với chúng ta đánh máy

**[50:31 - 50:36]** đánh máy vầy thế nên là cái phần này khi mà các bạn làm thế bách này thì

**[50:36 - 50:40]** thường các bạn sẽ tới khoảng mất khoảng là từ 30 đến 45 phút

**[50:40 - 50:42]** cho cái phần bài tập này của chúng ta

**[50:43 - 50:46]** à

**[50:46 - 50:48]** là các bạn dư thời gian này các bạn là

**[50:48 - 50:51]** còn tất nhiên các bạn viết hết lại cũng được

**[50:51 - 50:53]** chỉ sợ là chúng ta không kịp thời gian

**[50:54 - 50:58]** nếu mà các bạn là viết nhanh thì chúng ta vẫn thừa kịp

**[50:58 - 51:01]** à nhưng các bạn viết trọng thì có thể là không kịp

**[51:01 - 51:03]** à nên chúng ta lý ý

**[51:04 - 51:07]** đấy là bài số 1 của các bạn

**[51:07 - 51:09]** tiếp theo chúng ta sẽ sang bài số 2

**[51:10 - 51:12]** bài số 2 là bài này đúng không các bạn

**[51:16 - 51:18]** bài số 2 tới ra cho các bạn không phải bài nào

**[51:20 - 51:22]** hay là tôi lạnh nhầm bài

**[51:22 - 51:23]** dạ đúng rồi cô

**[51:23 - 51:25]** đúng rồi đúng không

**[51:25 - 51:27]** thì đây là bài số 2 chúng ta vẫn là

**[51:27 - 51:31]** bài đó là cho trước cái mãng huồn của phần giáo diện

**[51:31 - 51:32]** 1 phần

**[51:32 - 51:33]** à đó

**[51:33 - 51:36]** nhờ bà bây giờ yêu cầu các bạn là sửa

**[51:36 - 51:39]** thì cũng tương tự như ở đây nó khác đó là gì các bạn có

**[51:39 - 51:40]** phần giáo diện của bạn đó là sớt

**[51:40 - 51:43]** tức là các bạn dạng là tìm kiến sản thỏ

**[51:43 - 51:45]** cái này thì thực ra các bạn làm đi làm lại nhiều rồi

**[51:45 - 51:46]** nhờ

**[51:46 - 51:50]** làm thực tế khi các bạn làm các phần bài tập và tôi yêu cầu

**[51:50 - 51:53]** trong phần môn xây dựng web an toàn

**[51:53 - 51:55]** nó không nhảy web an toàn

**[51:57 - 51:58]** thì ở đây các bạn lý ý

**[51:58 - 52:00]** cái này này

**[52:00 - 52:00]** wow

**[52:01 - 52:04]** với đây bài cho thì các bạn sẽ nhìn thấy ở đây trong cái

**[52:04 - 52:07]** bảng của chúng ta có ID có tên sản phẩm này

**[52:07 - 52:10]** thì ai đi các bạn nhìn thấy trong cơ sở dữ liệu chúng ta có

**[52:10 - 52:11]** tên sản phẩm có

**[52:11 - 52:12]** bài có

**[52:12 - 52:13]** môn tảng có

**[52:13 - 52:15]** nhưng loại sản phẩm các bạn sẽ thấy là

**[52:15 - 52:17]** không có

**[52:17 - 52:22]** thì khi mà các bạn nhìn thấy ra những cái gì không có thì các bạn có thể một các bạn để chống

**[52:22 - 52:24]** hai là theo đúng cái

**[52:24 - 52:29]** cái yêu cầu đề bài đây các bạn khi loại một thì các bạn cứ chiên hết loại một vào cho tôi

**[52:29 - 52:30]** nhờ

**[52:30 - 52:32]** những cái gì không có thì các bạn có thể là dạng định

**[52:32 - 52:33]** wow

**[52:33 - 52:38]** nhưng các bạn vẫn phải hiển thị đầy đủ cái thông tin theo định dạng mà để bài yêu cầu

**[52:38 - 52:43]** chứ không phải lúc này thắc mắc là loại sản phẩm không có trong cơ sở dữ liệu

**[52:43 - 52:44]** thì làm sao mà chui vấn được

**[52:44 - 52:47]** nhờ cái đấy là các bạn không hiểu bản chất rồi

**[52:47 - 52:47]** oh

**[52:47 - 52:53]** cái gì chui vấn được từ cơ sở dữ liệu thì các bạn chui vấn còn cái gì không có thì các bạn sẽ phải

**[52:53 - 52:55]** tự chèn vào hoặc là tự định nghĩa nó ra

**[52:55 - 52:56]** nhờ

**[52:56 - 52:59]** và đây các bạn sẽ thấy là loại sản phẩm chứ không có trong cơ sở dữ liệu thì các bạn cũng phải

**[52:59 - 53:01]** vẫn phải hiển thị thông tin về loại sản phẩm

**[53:02 - 53:03]** các bạn để chống cũng được

**[53:03 - 53:04]** nhờ

**[53:04 - 53:05]** nên là chúng ta li为

**[53:05 - 53:11]** chứ không phải là các bạn cắt bớt của tôi đi một cái oh sản loại sản phẩm này

**[53:11 - 53:13]** nhờ đây chính là cái cái một cái mẹo

**[53:13 - 53:17]** để xem là cái cái cách các bạn hiểu nó có đúng hay không

**[53:17 - 53:18]** nhờ

**[53:18 - 53:21]** nè

**[53:21 - 53:25]** không phải là tự những cái thông tin nào phải có trong cơ sở dữ liệu tôi mới hiển thị

**[53:25 - 53:26]** tôi có thể hiển thị những cái khác

**[53:26 - 53:27]** đúng không

**[53:27 - 53:30]** vấn đây là cái không có thì tôi phải tìm cách tôi hiển thị

**[53:30 - 53:33]** đây là cái lý vị tôi với cái bài này

**[53:33 - 53:36]** chứ không đúng ở đây thẳng mắt là

**[53:36 - 53:39]** phải hiển rõ cái phần là mình không hiểu cái gì cả

**[53:39 - 53:40]** nè

**[53:40 - 53:44]** tiếp theo ở đây thì với giảng bài chúng ta cũng tương tự như thế

**[53:44 - 53:46]** cũng có phần cơ sở dữ liệu là gì

**[53:46 - 53:48]** tài khoản là gì

**[53:48 - 53:51]** vai trò là gì, biến phuyên là gì thì giống nhau

**[53:51 - 53:53]** chỉ khác cái phần phía sau, phần xử lý

**[53:53 - 53:54]** oh

**[53:54 - 53:58]** thì ở đây đó tìm kiếm thành công thì hiện thị danh sắt sản phẩm theo cái bảng này

**[53:58 - 53:59]** oh

**[53:59 - 54:05]** và ở đây 2 cái đường mỗi 1 cái sản phẩm thì sẽ có 2 cái đường linh

**[54:05 - 54:07]** là cập nhật và xóa

**[54:07 - 54:12]** thì tương ứng với tương ứng tới là 2 chức năng là sửa

**[54:12 - 54:13]** update này

**[54:13 - 54:16]** và xóa của sản phẩm đó

**[54:16 - 54:20]** tức là nó sẽ phải đính kem với cái ID của sản phẩm

**[54:20 - 54:23]** và đính kem này chính là nó sẽ

**[54:23 - 54:27]** nếu mà đúng là nó sẽ liên kết tới cái bài số 1 của các bạn này

**[54:27 - 54:29]** tức là cái update của các bạn đã có rồi

**[54:29 - 54:31]** nhưng cái bài đấy là bài POT

**[54:31 - 54:33]** nó không tương sứng với bài này đâu

**[54:33 - 54:37]** nếu vô POT thì ở đây nó sẽ là 1 cái form 1 cái nút để các bạn sắp ít

**[54:37 - 54:39]** nhưng ở đây nó sẽ là ghép

**[54:39 - 54:42]** linh thì các bạn là sẽ là dùng ghép này

**[54:42 - 54:43]** nhờ

**[54:43 - 54:46]** nên ở đây chúng ta sẽ là cái phương tức ghép

**[54:46 - 54:48]** thì nó chính là khi mà các bạn ấn với cập nhật này

**[54:48 - 54:52]** tương ứng nó sẽ nhảy sang cái update chân PPP bài trước của các bạn

**[54:52 - 54:56]** và bản thân chúng ta đang tách dời từ mục í hệ thống sao thành cảm y

**[54:56 - 54:58]** chức năng nhỏ để chúng ta là

**[54:58 - 55:00]** vậy thì tương tượng như thế

**[55:00 - 55:01]** Cũng thế, dòng thứ 1

**[55:03 - 55:06]** Bất cả những phần khởi tạo phiên kiểm tra truyền truy cập

**[55:06 - 55:10]** tạo CSRF tốt cơn cái nổ cơ sở giữ liệu dông hệt như bài mục

**[55:10 - 55:14]** Vâng, và tất cả các bài là dống nhau

**[55:14 - 55:16]** À, cái này không có gì đẳng nói

**[55:17 - 55:19]** Khát nhau một chút

**[55:19 - 55:21]** Đó là trước dòng thứ 8

**[55:22 - 55:24]** Thì các bạn sẽ có dòng thứ 8 là dòng nào

**[55:25 - 55:26]** Đây

**[55:32 - 55:33]** Đây, trước dòng thứ 8

**[55:33 - 55:35]** Nó sẽ là channel trước đây

**[55:36 - 55:37]** Tức là gì?

**[55:37 - 55:40]** Các bạn yêu cầu đề bài là gì?

**[55:40 - 55:42]** Chỉ người dùng có vai trò ớt minh

**[55:42 - 55:44]** Mở quốc nguyên truy cập vào

**[55:45 - 55:47]** Vào vào chức năng này, vì thế là gì?

**[55:47 - 55:50]** Chúng ta phải check vai trò ở trước cái này

**[55:51 - 55:55]** Đó là gì? Nếu người dùng là ớt minh thì mới hiển thị cái form này cho các bạn

**[55:55 - 55:59]** Còn nếu mà không thì sẽ không có hiển thị cái form này

**[55:59 - 56:03]** Nên là chắc chắn cái dòng này chúng ta sẽ bị check cái liên quan

**[56:03 - 56:04]** Dạ

**[56:04 - 56:05]** Đãi

**[56:06 - 56:10]** Thì ở đây chúng ta sẽ check liên quan đến cái iset word này

**[56:10 - 56:12]** Đó là gì?

**[56:12 - 56:16]** Nếu mà cái tự khó này chưa được gửi hay là cái form này chưa được gửi

**[56:16 - 56:19]** Thì nó sẽ hiển thị cái form

**[56:22 - 56:26]** Nếu mà nó chưa được gửi thì nó sẽ hiển thị cái form

**[56:26 - 56:28]** Còn nếu mà nó... đây là cái key đây

**[56:30 - 56:31]** Key word đây

**[56:31 - 56:32]** Dạ

**[56:32 - 56:36]** Nếu thăm tham số này nó chưa được thiết lập tương ứng với cái form này chưa được gửi

**[56:36 - 56:40]** Thì nó sẽ hiển thị cái form này của các bạn

**[56:40 - 56:43]** Nó sẽ hiển thị cái form

**[56:43 - 56:49]** Còn nếu mà được thiết lập thì lúc này chúng ta sẽ rưới dạng là driven có sở dữ liệu và hiển thị cái bang tương ứng phía dưới

**[56:49 - 56:50]** Dạ

**[56:50 - 56:56]** Thì cái trước dòng thứ 8 thì các bạn sẽ phải có iset liên quan đến việc check cái tham số này

**[56:56 - 57:01]** Thì đây đó là cái tham số chúng ta đó là key word

**[57:01 - 57:05]** Và chưa ở đây là chưa sắc lập giá trị này

**[57:05 - 57:07]** Thì hiển thị form tìm kiệm

**[57:07 - 57:09]** Thì tương ứng phần hiển thị

**[57:09 - 57:11]** Tiếp tiêu là trước dòng thứ 14

**[57:11 - 57:13]** Dòng 14 là dòng nào

**[57:13 - 57:16]** Dạ đây

**[57:16 - 57:21]** Thì lúc này các bạn sẽ có cái liệu gì cho tôi

**[57:22 - 57:34]** Tại sao là có cái màu đỏ thì các bạn sẽ tương ứng với châu yếp vào đây và cái yếp vào đây

**[57:34 - 57:35]** Yếp

**[57:35 - 57:37]** Diều kiện gì đó của các bạn

**[57:37 - 57:42]** Và ở phô trước đóng form này các bạn phải đóng cái yếp của các bạn lại

**[57:42 - 57:43]** Dạ

**[57:43 - 57:46]** Tức là yếp thì hiển thị cái form này

**[57:46 - 57:51]** Nên vì thế mà là tại sao tôi là gì trước dòng thứ 14 chứ tôi không nói

**[57:51 - 57:56]** Là sau dòng trước dòng thứ 14 chúng ta sẽ chèn cái yếp tiếp theo

**[57:56 - 57:59]** Chứ không phải là gì trước dòng thứ 13

**[57:59 - 58:00]** Nói

**[58:00 - 58:01]** Các bạn lý bí

**[58:01 - 58:08]** Thì trước dòng thứ 14 các bạn sẽ yếp liên quan đến cái

**[58:08 - 58:11]** Họ là eo đấy, chính là cái eo đấy

**[58:11 - 58:12]** Eo

**[58:12 - 58:14]** Eo thì sao

**[58:14 - 58:16]** Tức là cái này đã được sắc lập giá trị rồi

**[58:16 - 58:18]** Thì lúc này là trí vấn cơ sở dữ liệu

**[58:18 - 58:20]** Nói

**[58:20 - 58:23]** Trí vấn này có câu trí vấn cho các bạn ăn sẵn luôn rồi

**[58:23 - 58:25]** Có prepare luôn rồi

**[58:25 - 58:27]** Nói

**[58:27 - 58:29]** Sao from product where

**[58:29 - 58:33]** Name the line, line cái gì các bạn hiển thị vào, chèn thông tin vào

**[58:33 - 58:34]** Nói

**[58:34 - 58:39]** Còn cái vấn đề bạn đổ dữ liệu vào thì các bạn sẽ phải tự sử lý

**[58:39 - 58:40]** Nha

**[58:40 - 58:42]** Và hiển thị cái này

**[58:42 - 58:45]** Hiển thị cái

**[58:45 - 58:50]** Cái form này thì các bạn sẽ giống như câu phần đổ cái category ID

**[58:50 - 58:51]** Nho

**[58:51 - 58:57]** Và các bạn vẫn dùng lạnh guai, lạnh thó gì đó để quét hết tất cả các cái record

**[58:57 - 58:59]** Mà các bạn trí vấn ra được

**[58:59 - 59:03]** Và các bạn đổ ra từ cái o của cái bản cơ sở dữ liệu này

**[59:03 - 59:04]** À, bản này

**[59:04 - 59:05]** Nó

**[59:05 - 59:08]** Tương ứng mỗi một cái record là từ hướng với một tê đê

**[59:08 - 59:09]** Nó

**[59:09 - 59:10]** Mỗi một cái o

**[59:10 - 59:12]** Hay một cái view trong cái trường

**[59:12 - 59:14]** Các bạn thì nó từ hướng với một tê đê

**[59:14 - 59:15]** À

**[59:15 - 59:18]** Một record thì từ hướng một tê đê

**[59:18 - 59:19]** Nó

**[59:19 - 59:22]** Một trường thì từ hướng với một tê đê

**[59:22 - 59:24]** Các bạn sẽ đổ ra cái bản dữ liệu

**[59:24 - 59:25]** À

**[59:25 - 59:29]** Và chỉ lý cho các bạn về 2 cái dòng phía sau của mỗi một cái dầu

**[59:29 - 59:31]** Ở mỗi một cái sản phẩm thôi

**[59:31 - 59:32]** Nho

**[59:32 - 59:35]** Đây là 2 cái link mà các bạn sẽ chèn vào phía sau

**[59:35 - 59:36]** Nho

**[59:36 - 59:38]** Thì ở đây nó sẽ có phần ID đây

**[59:38 - 59:40]** Chính theo yếu cầu đề bài

**[59:40 - 59:41]** À

**[59:41 - 59:42]** ID từ hướng

**[59:42 - 59:44]** Updates theo ID nào

**[59:44 - 59:45]** Oh

**[59:45 - 59:46]** Delete theo cái ID nào

**[59:46 - 59:49]** À thì các bạn sẽ chèn từ hướng với nó

**[59:49 - 59:52]** À thì đấy là với gái phần của bài

**[59:52 - 59:54]** Số

**[59:54 - 59:55]** Đây là bài khác rồi

**[59:55 - 59:56]** Nó

**[59:56 - 59:59]** Bài số 2 mà các bạn được giao cho

**[60:10 - 60:11]** Các bạn là rõ chưa?

**[60:15 - 60:17]** Tôi chỉ ở cơ nhanh quá không?

**[60:27 - 60:30]** Nếu các bạn là rõ rồi thì các bạn sẽ giữa

**[60:30 - 60:32]** nhân số 2 cho tôi.

**[60:32 - 62:34]** Ok.

**[62:37 - 62:42]** Thì với phần trữ của tôi về 3 bài trong đó có 1 bài mà

**[62:42 - 62:44]** chưa ra cho các bạn và 2 bài mới ra

**[62:45 - 62:47]** để các bạn nắm được tinh thần

**[62:47 - 62:50]** cũng như cách cức mà chúng ta sẽ làm với cái phần bài này như thế nào.

**[62:51 - 62:54]** Thì sau buổi ngày hôm nay

**[62:54 - 62:58]** thì nhiệm vụ của các bạn sẽ là sửa lại 2 cái bài đã được ra.

**[62:59 - 63:01]** Những bạn nào làm đúng rồi thì thời chứ thôi.

**[63:02 - 63:04]** Những bạn nào làm chưa đúng

**[63:04 - 63:07]** thì các bạn sẽ sửa lại và gửi lại trên

**[63:08 - 63:11]** cái nhóm lớp đó tương với bài đó.

**[63:11 - 63:14]** Các bạn gửi thêm chứ các bạn không phải

**[63:14 - 63:18]** xóa cái bài cũ đi và các bạn ký do là bài sửa vào đây cho tôi.

**[63:19 - 63:20]** Các bạn rõ chưa?

**[63:23 - 63:24]** Dạ rồi.

**[63:25 - 63:25]** Rồi.

**[63:27 - 63:30]** Trong quá trình làm cũng như là cách cức mà chúng ta học như thế này thì

**[63:30 - 63:31]** các bạn có thấy ổn không?

**[63:33 - 63:34]** Có cần phải điều chỉnh gì không?

**[63:43 - 63:45]** Có ai có câu hỏi có tắc mắc?

**[63:45 - 63:46]** Dì không?

**[63:52 - 63:52]** Rồi.

**[63:52 - 63:56]** Nếu các bạn đã rõ và không có câu hỏi gì thì các bạn sẽ

**[63:56 - 63:59]** về thực hiện theo đúng yêu cầu mà tôi yêu cầu.

**[63:59 - 64:01]** Bữa hôm nay thì chúng ta sẽ dừng tại đây.

**[64:02 - 64:07]** Và từ mức như thế là buổi sau tuần sau thì các bạn cũng sẽ có các bài tập

**[64:07 - 64:11]** và chúng ta sẽ có một buổi để chứa các bài tập đó

**[64:11 - 64:12]** và toàn học một buổi để trở chung.

**[64:13 - 64:18]** Và tôi hy vọng là khi và cái cái chứa các bài sau thì cũng chỉ tương ứng tức là

**[64:18 - 64:19]** đưa cho các bạn ký định hướng thôi.

**[64:19 - 64:22]** Còn chi tiết các câu lệnh thì chúng ta sẽ

**[64:22 - 64:24]** tôi sẽ không đi sâu và chi tiết các câu lệnh.

**[64:24 - 64:24]** Nói không?

**[64:25 - 64:28]** Và thường chúng ta sẽ anh xã lại sang cái phần bài số 1.

**[64:29 - 64:30]** Nên là các bạn lưu ý cho tôi.

**[64:31 - 64:35]** Và như tôi nói là mặc dù chúng ta có rất nhiều các cái dạng bài

**[64:35 - 64:39]** nhưng bản chất quay lại nó vẫn quý về chung một cái dạng chung.

**[64:39 - 64:42]** Nó quý trình thì nó sẽ giống hẹp nhau.

**[64:42 - 64:45]** Và như tôi nói cái phần 1 điểm thì không bài nào khác bài nào.

**[64:46 - 64:48]** Nên là chúng ta chỉ khác tham số.

**[64:48 - 64:52]** Nên là bài này chắc chắn ai cũng sẽ được 1 điểm nếu mà

**[64:52 - 64:58]** học nghe và học làm theo những cái gì mà tôi nói tôi chữa.

**[64:59 - 65:00]** Nên là các bạn

**[65:00 - 65:05]** Rồi, bữa hôm nay chúng ta sẽ tạm dừng lại đây

**[65:05 - 65:06]** Mời các bạn nhỉ

**[65:06 - 65:09]** Và các bạn nhớ cái nhậm vụ của chúng ta nha
